<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\ContentPurchase;
use App\Models\ContentTracking;
use App\Services\RazorpayService;
use Illuminate\Http\Request;
use RuntimeException;

class ContentController extends Controller
{
    public function index(Request $request, string $type = null)
    {
        $type = $type ?: $request->query('type');
        $query = Content::query()->where('status', 'active');

        if (in_array($type, ['material', 'mock'], true)) $query->where('type', $type);
        if ($request->filled('class')) $query->where('class_name', $request->input('class'));
        if ($request->filled('subject')) $query->where('subject_name', 'like', '%'.$request->input('subject').'%');
        if ($request->filled('buy_status') && in_array($request->input('buy_status'), ['free', 'paid'], true)) {
            $query->where('buy_status', $request->input('buy_status'));
        }
        if ($request->filled('q')) $query->where(function ($q) use ($request) {
            $term = '%'.$request->input('q').'%';
            $q->where('title', 'like', $term)->orWhere('description', 'like', $term)->orWhere('subject_name', 'like', $term);
        });

        $classes = Content::where('status', 'active')->whereNotNull('class_name')->distinct()->pluck('class_name')->sort();
        $subjects = Content::where('status', 'active')->whereNotNull('subject_name')->distinct()->pluck('subject_name')->sort();

        return view('content.index', [
            'contents' => $query->latest()->paginate(12)->withQueryString(),
            'type' => $type,
            'classes' => $classes,
            'subjects' => $subjects,
        ]);
    }

    public function show(Content $content)
    {
        abort_unless($content->status === 'active', 404);
        return view('content.show', compact('content'));
    }

    public function preview(Request $request, Content $content)
    {
        abort_unless($content->status === 'active', 404);
        $this->track($request, $content, 'preview');
        return view('content.preview', compact('content'));
    }

    public function buy(Request $request, Content $content)
    {
        abort_unless($content->status === 'active', 404);
        $this->track($request, $content, 'buy');

        if ($content->buy_status === 'free') {
            $this->grantFreePurchase($request, $content);
            return redirect()->route('content.download', $content)->with('success', 'Your free content is ready.');
        }

        $owned = ContentPurchase::where(['user_id' => $request->user()->id, 'content_id' => $content->id, 'status' => 'paid'])->exists();
        return view('content.checkout', compact('content', 'owned'));
    }

    public function createOrder(Request $request, Content $content, RazorpayService $razorpay)
    {
        abort_unless($content->status === 'active' && $content->buy_status === 'paid', 404);
        if (ContentPurchase::where(['user_id' => $request->user()->id, 'content_id' => $content->id, 'status' => 'paid'])->exists()) {
            return response()->json(['message' => 'Content already purchased.'], 409);
        }

        try {
            $order = $razorpay->createOrder((int) round(((float) $content->price) * 100), 'content_'.$content->id.'_'.now()->timestamp, ['content_id' => (string) $content->id]);
        } catch (RuntimeException $exception) {
            return response()->json(['message' => $exception->getMessage()], 503);
        }

        ContentPurchase::updateOrCreate(
            ['user_id' => $request->user()->id, 'content_id' => $content->id],
            ['provider_order_id' => $order['id'], 'amount' => $content->price, 'status' => 'created']
        );

        return response()->json(['key' => $razorpay->keyId(), 'order' => $order, 'content' => $content->title]);
    }

    public function verifyPayment(Request $request, Content $content, RazorpayService $razorpay)
    {
        $data = $request->validate(['razorpay_order_id' => ['required', 'string'], 'razorpay_payment_id' => ['required', 'string'], 'razorpay_signature' => ['required', 'string']]);
        $purchase = ContentPurchase::where(['user_id' => $request->user()->id, 'content_id' => $content->id, 'provider_order_id' => $data['razorpay_order_id']])->firstOrFail();

        abort_unless($razorpay->verifySignature($data['razorpay_order_id'], $data['razorpay_payment_id'], $data['razorpay_signature']), 422, 'Payment signature verification failed.');
        $purchase->update(['provider_payment_id' => $data['razorpay_payment_id'], 'status' => 'paid']);

        return redirect()->route('content.download', $content)->with('success', 'Payment verified. Your content is ready.');
    }

    public function download(Request $request, Content $content)
    {
        abort_unless($content->status === 'active', 404);
        $owned = $content->buy_status === 'free' || ContentPurchase::where(['user_id' => $request->user()->id, 'content_id' => $content->id, 'status' => 'paid'])->exists();
        abort_unless($owned, 403, 'Purchase this content before downloading it.');
        $this->track($request, $content, 'download');
        $content->increment('downloads');
        return response($content->complete_html)
            ->header('Content-Type', 'text/html; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="'.($content->content_id ?: 'content').'.html"');
    }

    private function track(Request $request, Content $content, string $event): void
    {
        ContentTracking::create(['user_id' => optional($request->user())->id, 'content_id' => $content->id, 'event' => $event, 'ip_address' => $request->ip(), 'user_agent' => $request->userAgent()]);
    }

    private function grantFreePurchase(Request $request, Content $content): void
    {
        ContentPurchase::updateOrCreate(['user_id' => $request->user()->id, 'content_id' => $content->id], ['amount' => 0, 'status' => 'paid']);
    }
}
