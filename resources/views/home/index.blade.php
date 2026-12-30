@extends('layouts::index')

@section('content')
<!-- HERO -->
<header class="hero">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-7">
        <h1>Andreas<br>Sitepu</h1>
        <p class="lead mt-4">Informatics student specializing in Data Science. I build machine learning and computer vision models, and full-stack apps that people actually use.</p>
        <div class="d-flex flex-wrap gap-3 mt-4">
          <a href="#projects" class="btn btn-cobalt btn-lg px-4">See my projects</a>
          <a href="mailto:sitepuandreas6@gmail.com" class="btn btn-ink btn-lg px-4">Email me</a>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="panel">
          <div class="pixel-strip" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div>
          <dl class="idcard m-0 p-4">
            <dt>University</dt><dd>Universitas Kristen Satya Wacana, Salatiga</dd>
            <dt>Program</dt><dd>Informatics (Data Science), expected July 2027</dd>
            <dt>GPA</dt><dd>3.75 / 4.00</dd>
            <dt>Focus</dt><dd>Machine learning, computer vision, full-stack development</dd>
          </dl>
        </div>
      </div>
    </div>
  </div>
</header>

<!-- ABOUT -->
<section class="section" id="about">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4"><h2>About me</h2></div>
      <div class="col-lg-8">
        <p>I work across data analysis, machine learning, software development and business innovation. My toolkit is Python, data processing, computer vision and full-stack web development.</p>
        <p>I have led technology projects and cross-functional teams, built a POS system with Alfamart, launched a barter-based transaction platform, and secured government funding for a student business. I also like turning a rough idea into something a team can ship and an investor can understand.</p>
      </div>
    </div>
  </div>
</section>

<!-- PROJECTS -->
<section class="section" id="projects">
  <div class="container">
    <h2 class="mb-5">Projects</h2>
    <div class="row g-4">
      <div class="col-lg-8">
        <article class="panel project p-4 h-100">
          <span class="year">2025</span>
          <h3>Point of Sale System x Alfamart</h3>
          <p>Designed and developed a Point of Sale system in collaboration with Alfamart, improving transaction efficiency and retail management. The team worked in an Agile workflow with Git version control.</p>
          <div><span class="tag">Agile</span><span class="tag">Git</span><span class="tag">Team development</span></div>
        </article>
      </div>
      <div class="col-lg-4">
        <article class="panel project p-4 h-100">
          <span class="year">2024</span>
          <h3>BarterZone</h3>
          <p>I led the development of a barter-based platform that makes item exchange simple and smooth.</p>
          <div><span class="tag">Team lead</span><span class="tag">Web app</span></div>
        </article>
      </div>
      <div class="col-12">
        <article class="panel project p-4">
          <div class="row g-3 align-items-center">
            <div class="col-lg-8">
              <span class="year">2024</span>
              <h3>Research project: image compression and super-resolution</h3>
              <p class="mb-0">Processed and analyzed large-scale datasets in Python, ran exploratory data analysis, trained machine learning models, and built image compression and super-resolution pipelines to improve model performance.</p>
            </div>
            <div class="col-lg-4"><span class="tag">Python</span><span class="tag">Deep learning</span><span class="tag">Computer vision</span><span class="tag">EDA</span></div>
          </div>
        </article>
      </div>
    </div>
  </div>
</section>

<!-- EXPERIENCE -->
<section class="section" id="experience">
  <div class="container">
    <h2 class="mb-5">Experience</h2>
    <div class="row g-5">
      <div class="col-lg-6">
        <h3 class="h5 mb-4">Work</h3>
        <div class="timeline">
          <div class="timeline-item">
            <div class="when">April 2026 – July 2026</div>
            <h3>Data Analyst Intern</h3>
            <div class="org">PT Bank Rakyat Indonesia</div>
            <ul>
              <li>Built a website-based automated system for the Internal department.</li>
              <li>Assisting in customer segmentation mapping (segmentation based on account balance, transaction frequency, or spending patterns).</li>
              <li>Analyzing credit default trends and suspicious transaction patterns for basic fraud detection.</li>
            </ul>
          </div>
          <div class="timeline-item">
            <div class="when">August 2024 – December 2024</div>
            <h3>Assistant Lecturer</h3>
            <div class="org">Universitas Kristen Satya Wacana, Salatiga</div>
            <ul>
              <li>Assisted in teaching programming and data analysis courses.</li>
              <li>Guided students through coding problems and data analysis techniques.</li>
              <li>Helped prepare teaching materials, assignments and evaluations.</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <h3 class="h5 mb-4">Organization</h3>
        <div class="timeline">
          <div class="timeline-item">
            <div class="when">April 2025 – August 2025</div>
            <h3>Head Event Coordinator</h3>
            <div class="org">Latihan Dasar Kepemimpinan</div>
            <ul>
              <li>Designed the rundown and contacted resource persons for the leadership training.</li>
              <li>Led participant supervision for a 300-person program, keeping operations smooth.</li>
            </ul>
          </div>
        </div>
        <h3 class="h5 mt-5 mb-3">Education</h3>
        <div class="panel p-4">
          <h3 class="h6 fw-bold mb-1">Universitas Kristen Satya Wacana</h3>
          <p class="mb-2">Undergraduate in Informatics (Data Science), GPA 3.75/4.00</p>
          <p class="mb-0 small text-secondary">Participant in UI/UX ISFEST, PKM, and Competitive Programming at Universitas Sebelas Maret.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- AWARDS -->
<section class="section" id="awards">
  <div class="container">
    <h2 class="mb-5">Awards &amp; achievements</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="award">
          <h3>Belmawa funding</h3>
          <div class="where">2024, Salatiga</div>
          <p class="mt-2">Won P2MW funding from the Ministry of Education, raised IDR 10 million, and pitched the business to multiple investors.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="award">
          <h3>Semifinalist, Budaya GO</h3>
          <div class="where">2025, Jakarta, National Game Development Competition</div>
          <p class="mt-2">Built a horror game on Roblox as backend engineer, with interactive gameplay features.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="award">
          <h3>Top 5, Hult Prize UKSW</h3>
          <div class="where">2024, Salatiga</div>
          <p class="mt-2">Designed a fintech business that helps SMEs manage their finances and make better decisions.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section" id="skills">
  <div class="container">
    <h2 class="mb-5">Skills</h2>

    @forelse ($skillTypes as $skillType)
      <div class="mb-5">
        <h3 class="h4">{{ $skillType->name }}</h3>
        @if ($skillType->description)
          <p class="text-secondary">{{ $skillType->description }}</p>
        @endif

        <div class="row g-4">
          @foreach ($skillType->skills as $skill)
            <div class="col-md-6 col-lg-4">
              <div class="panel h-100">
                @if ($skill->image)
                  <img src="{{ asset('storage/' . $skill->image) }}" class="w-100 object-fit-cover"
                       style="height: 180px;" alt="{{ $skill->title }}">
                @endif
                <div class="p-3">
                  <h4 class="h5 fw-bold mb-1">{{ $skill->title }}</h4>
                  <p class="mb-0 small">{{ $skill->synopsis }}</p>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    @empty
      <p class="text-secondary">Belum ada skill yang ditampilkan.</p>
    @endforelse
  </div>
</section>

<!-- CONTACT -->
<section class="section" id="contact">
  <div class="container">
    <div class="panel p-4 p-md-5">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <h2>Let's work together</h2>
          <p class="mb-0">Open to internships, research collaborations and project work in data science and software development.</p>
        </div>
        <div class="col-lg-5 d-flex flex-wrap gap-3 justify-content-lg-end">
          <a class="btn btn-cobalt px-4" href="mailto:sitepuandreas6@gmail.com">Send an email</a>
          <a class="btn btn-ink px-4" href="linkedin.com/in/andreas-sitepu-45553b455" target="_blank" rel="noopener">LinkedIn</a>
          <a class="btn btn-ink px-4" href="https://github.com/apriamid" target="_blank" rel="noopener">GitHub</a>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
