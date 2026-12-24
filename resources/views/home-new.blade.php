
<style>
    .advertisement-section {
        margin: 24px 0;
        padding: 24px;
        background: var(--bg2);
        border: 1px solid var(--line);
        border-radius: var(--r);
    }
    .ad-wrapper {
        text-align: center;
        max-width: 800px;
        margin: 0 auto;
    }
</style>

<section class="hero-section">
    <div class="container hero-grid">
        <div class="hero-content">
            <span class="eyebrow">
                <span class="eyebrow-dot"></span>
                EDUCATIONAL CONTENT DEVELOPMENT · INDIA
            </span>

            <h1>
                Better content.<br>
                <span class="accent">Better learning.</span>
            </h1>

            <p>
                We create curriculum-aligned study material, mock papers
                and assessment solutions that help schools, educators
                and learning platforms deliver better outcomes.
            </p>

            <div class="hero-actions">
                <a href="{{ route('content.materials') }}" class="btn btn-primary">
                    Explore study material
                    <i data-lucide="arrow-up-right"></i>
                </a>

                <a href="{{ route('content.mocks') }}" class="btn btn-outline">
                    Browse mock papers
                    <i data-lucide="arrow-right"></i>
                </a>
            </div>

            <div class="hero-trust">
                <div class="trust-item">
                    <i data-lucide="book-open-check"></i>
                    <span>Curriculum aligned</span>
                </div>
                <div class="trust-item">
                    <i data-lucide="badge-check"></i>
                    <span>Expert reviewed</span>
                </div>
                <div class="trust-item">
                    <i data-lucide="target"></i>
                    <span>Learning focused</span>
                </div>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-visual-bg"></div>

            <div class="hero-main-card">
                <div class="hero-card-top">
                    <div class="hero-card-icon">
                        <i data-lucide="graduation-cap"></i>
                    </div>
                    <span class="hero-card-tag">OUR APPROACH</span>
                </div>

                <span class="hero-card-label">Built for real classrooms</span>

                <h2>Research-led.<br>Syllabus-mapped.<br><span>Ready to use.</span></h2>

                <p>
                    From worksheets to complete mock-test series,
                    every resource is designed to make learning clearer
                    and measurable.
                </p>

                <div class="hero-card-divider"></div>

                <div class="hero-card-footer">
                    <span><i data-lucide="check-circle-2"></i> Quality focused</span>
                    <span><i data-lucide="check-circle-2"></i> Learner first</span>
                </div>
            </div>

            <div class="floating-card floating-card-one">
                <div class="floating-icon blue">
                    <i data-lucide="book-open"></i>
                </div>
                <div>
                    <strong>Study Materials</strong>
                    <small>Learn at your pace</small>
                </div>
            </div>

            <div class="floating-card floating-card-two">
                <div class="floating-icon orange">
                    <i data-lucide="clipboard-check"></i>
                </div>
                <div>
                    <strong>Mock Assessments</strong>
                    <small>Practice with purpose</small>
                </div>
            </div>
        </div>
    </div>
</section>

        <!-- Advertisement Section Under Header -->
        @if($homePage && $homePage->sections()->where('section_key', 'advertisement')->where('is_visible', true)->exists())
            @foreach($homePage->sections()->where('section_key', 'advertisement')->where('is_visible', true)->get() as $adSection)
                <div class="advertisement-section">
                    <div class="container">
                        <div class="ad-wrapper">
                            {!! $adSection->html_content !!}
                        </div>
                    </div>
                </div>
            @endforeach
        @endif

<!-- STUDY MATERIALS -->
<section class="section section--tint" id="study-materials">
    <div class="container">
        <div class="section-head center">
            <span class="eyebrow">WHAT WE OFFER</span>
            <h2>Everything learners need to <span class="accent">move forward.</span></h2>
            <p>
                Structured learning resources designed to simplify concepts,
                strengthen understanding and build confidence.
            </p>
        </div>

        <div class="grid-2 enhanced-grid">
            <article class="product-card enhanced-card">
                <div class="card-top">
                    <div class="icon-badge lg">
                        <i data-lucide="book-open-text"></i>
                    </div>
                    <span class="card-number">01</span>
                </div>

                <div class="card-content">
                    <span class="card-category">LEARN & UNDERSTAND</span>
                    <h3>Class-wise study material</h3>
                    <p>
                        Build strong foundations with concept notes,
                        solved examples and carefully structured
                        practice pages for school learners.
                    </p>

                    <a href="{{ route('content.materials') }}" class="link-arrow">
                        Explore study material
                        <i data-lucide="arrow-up-right"></i>
                    </a>
                </div>
            </article>

            <article class="product-card enhanced-card">
                <div class="card-top">
                    <div class="icon-badge lg orange-icon">
                        <i data-lucide="notebook-pen"></i>
                    </div>
                    <span class="card-number">02</span>
                </div>

                <div class="card-content">
                    <span class="card-category">REVISE & PRACTICE</span>
                    <h3>Revision and worksheet packs</h3>
                    <p>
                        Focused exercises and revision resources
                        that support homework, classroom activities
                        and stronger concept retention.
                    </p>

                    <a href="{{ route('contact') }}" class="link-arrow">
                        Request a sample
                        <i data-lucide="arrow-up-right"></i>
                    </a>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- MOCK PAPERS -->
<section class="section" id="mock-papers">
    <div class="container">
        <div class="section-head center">
            <span class="eyebrow">ASSESSMENT SOLUTIONS</span>
            <h2>Prepare better. <span class="accent">Perform with confidence.</span></h2>
            <p>
                Realistic practice experiences that help learners
                develop accuracy, speed and exam readiness.
            </p>
        </div>

        <div class="grid-2 enhanced-grid">
            <article class="product-card enhanced-card">
                <div class="card-top">
                    <div class="icon-badge lg purple-icon">
                        <i data-lucide="clipboard-check"></i>
                    </div>
                    <span class="card-number">03</span>
                </div>

                <div class="card-content">
                    <span class="card-category">EXAM PREPARATION</span>
                    <h3>Board and entrance mock papers</h3>
                    <p>
                        Exam-pattern practice papers with marking schemes
                        and solutions to help learners improve performance
                        under timed conditions.
                    </p>

                    <a href="{{ route('content.mocks') }}" class="link-arrow">
                        Explore mock papers
                        <i data-lucide="arrow-up-right"></i>
                    </a>
                </div>
            </article>

            <article class="product-card enhanced-card">
                <div class="card-top">
                    <div class="icon-badge lg green-icon">
                        <i data-lucide="chart-no-axes-combined"></i>
                    </div>
                    <span class="card-number">04</span>
                </div>

                <div class="card-content">
                    <span class="card-category">INSTITUTIONAL SOLUTIONS</span>
                    <h3>Assessment packs for institutions</h3>
                    <p>
                        Custom question banks and structured test series
                        designed around the needs of schools, educators
                        and learning platforms.
                    </p>

                    <a href="{{ route('contact') }}" class="link-arrow">
                        Build your test series
                        <i data-lucide="arrow-up-right"></i>
                    </a>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- WHY AVIANEDU -->
<section class="section-block enhanced-about">
    <div class="container about-grid">
        <div>
            <span class="eyebrow">THE AVIANEDU APPROACH</span>
            <h2>Content that respects the <span class="accent">learner.</span></h2>
        </div>

        <div class="about-content">
            <p>
                Great learning begins with great content. We bring together
                subject experts, academic reviewers and assessment designers
                to create educational resources that learners and teachers
                can trust.
            </p>

            <div class="about-points">
                <div>
                    <i data-lucide="check-circle-2"></i>
                    <span>Thoughtfully structured content</span>
                </div>
                <div>
                    <i data-lucide="check-circle-2"></i>
                    <span>Accuracy and quality assurance</span>
                </div>
                <div>
                    <i data-lucide="check-circle-2"></i>
                    <span>Designed around learning outcomes</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FINAL CTA -->
<section class="section cta-enhanced">
    <div class="container">
        <div class="cta-panel">
            <div class="cta-content">
                <span class="eyebrow">LET'S BUILD BETTER LEARNING</span>
                <h2>Have a learning project in mind?</h2>
                <p>
                    Let's create meaningful educational content
                    and assessment solutions for your learners.
                </p>
            </div>

            <a href="{{ route('contact') }}" class="btn btn-light">
                Talk to our team
                <i data-lucide="arrow-up-right"></i>
            </a>
        </div>
    </div>
</section>
