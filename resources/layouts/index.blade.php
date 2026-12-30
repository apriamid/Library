<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Andreas Sitepu | Data Science & Software Developer')</title>
<meta name="description" content="Portfolio of Andreas Sitepu, Informatics (Data Science) student at Universitas Kristen Satya Wacana.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Newsreader:opsz,wght@6..72,400;6..72,500&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>

:root{
  --paper:#EEF2F6; --ink:#12202F; --cobalt:#2B50E6; --signal:#F2B84B; --mist:#D5DEE8; --muted:#4A5A6B;
  --bs-body-bg:var(--paper); --bs-body-color:var(--ink);
  --bs-body-font-family:'Newsreader',Georgia,serif; --bs-body-font-size:1.125rem; --bs-body-line-height:1.65;
}
body{
  background-color:var(--paper);
  background-image:linear-gradient(var(--mist) 1px,transparent 1px),linear-gradient(90deg,var(--mist) 1px,transparent 1px);
  background-size:32px 32px; background-attachment:fixed;
}
h1,h2,h3,h4,.navbar-brand,.btn,.nav-link,.badge,.display-font{font-family:'Bricolage Grotesque',system-ui,sans-serif;letter-spacing:-.01em}
h2{font-weight:800;font-size:clamp(1.9rem,4vw,2.6rem)}
a{color:var(--cobalt)}
:focus-visible{outline:3px solid var(--signal);outline-offset:2px}
.section{padding:96px 0}
.panel{background:var(--paper);border:2px solid var(--ink);box-shadow:6px 6px 0 var(--ink)}
.navbar{background:rgba(238,242,246,.92);backdrop-filter:blur(6px);border-bottom:2px solid var(--ink)}
.navbar-brand{font-weight:800;color:var(--ink)}
.nav-link{font-weight:500;color:var(--ink)}
.nav-link:hover{color:var(--cobalt)}
.btn-cobalt{background:var(--cobalt);color:#fff;border:2px solid var(--ink);box-shadow:4px 4px 0 var(--ink);font-weight:700;border-radius:0}
.btn-cobalt:hover{background:#1f3fc0;color:#fff;transform:translate(2px,2px);box-shadow:2px 2px 0 var(--ink)}
.btn-ink{background:var(--paper);color:var(--ink);border:2px solid var(--ink);font-weight:700;border-radius:0}
.btn-ink:hover{background:var(--ink);color:var(--paper)}
/* Hero */
.hero{padding:88px 0 72px}
.hero h1{font-weight:800;font-size:clamp(3rem,9vw,6.5rem);line-height:.95}
.hero .lead{max-width:34rem;font-size:1.3rem}
.idcard dt{font-family:'Bricolage Grotesque',sans-serif;font-weight:700;font-size:.9rem;color:var(--muted)}
.idcard dd{margin-bottom:1rem;font-size:1.1rem}
.idcard dd:last-child{margin-bottom:0}
.pixel-strip{display:grid;grid-template-columns:repeat(8,1fr);height:12px;border-bottom:2px solid var(--ink)}
.pixel-strip span:nth-child(odd){background:var(--cobalt)}
.pixel-strip span:nth-child(3n){background:var(--signal)}
.pixel-strip span:nth-child(even){background:var(--ink)}
/* Projects */
.project h3{font-weight:700;font-size:1.4rem}
.project .year{font-family:'Bricolage Grotesque',sans-serif;font-weight:700;color:var(--cobalt)}
.tag{display:inline-block;border:1.5px solid var(--ink);padding:1px 10px;margin:0 6px 6px 0;font-family:'Bricolage Grotesque',sans-serif;font-size:.85rem;font-weight:500;background:#fff}
/* Timeline */
.timeline{border-left:3px solid var(--ink);margin-left:8px;padding-left:28px}
.timeline-item{position:relative;padding-bottom:36px}
.timeline-item:last-child{padding-bottom:0}
.timeline-item::before{content:"";position:absolute;left:-39px;top:8px;width:15px;height:15px;background:var(--signal);border:3px solid var(--ink)}
.timeline-item .when{font-family:'Bricolage Grotesque',sans-serif;font-weight:500;color:var(--muted);font-size:.95rem}
.timeline-item h3{font-size:1.25rem;font-weight:700;margin:0}
.timeline-item .org{font-style:italic}
.timeline-item ul{margin:.5rem 0 0;padding-left:1.1rem}
/* Awards */
.award{border-top:2px solid var(--ink);padding-top:16px;height:100%}
.award h3{font-size:1.2rem;font-weight:700}
.award .where{color:var(--muted);font-size:1rem}
/* Skills */
.skill-row{border-bottom:1.5px solid var(--mist);padding:12px 0}
.skill-row:last-child{border-bottom:0}
.skill-row h3{font-size:1rem;font-weight:700;margin:0 0 4px}
footer{border-top:2px solid var(--ink);background:var(--ink);color:var(--paper)}
footer a{color:var(--signal)}
/* Halaman admin */
.admin-wrap{padding:56px 0}
.table{--bs-table-bg:transparent}
.nav-auth form{margin:0}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}">Andreas Sitepu</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto gap-lg-2 align-items-lg-center">
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#projects">Projects</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#experience">Experience</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#awards">Awards</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#skills">Skills</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>

        @auth
          @if (auth()->user()->isAdmin())
            <li class="nav-item"><a class="nav-link" href="{{ route('skills.index') }}">Kelola Skill</a></li>
          @else
            <li class="nav-item"><a class="nav-link" href="{{ route('skill-types.index') }}">Tipe Skill</a></li>
          @endif
          <li class="nav-item nav-auth">
            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit" class="btn btn-ink btn-sm">Logout</button>
            </form>
          </li>
        @else
          <li class="nav-item"><a class="btn btn-ink btn-sm" href="{{ route('login') }}">Login</a></li>
        @endauth
      </ul>
    </div>
  </div>
</nav>

<main id="top">
  @if (session('success') || session('error'))
    <div class="container pt-4">
      @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif
      @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">
          {{ session('error') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif
    </div>
  @endif

  @yield('content')
</main>

<footer class="py-4">
  <div class="container d-flex flex-wrap justify-content-between gap-2">
    <span>&copy; 2026 Andreas Sitepu</span>
    <span>+62 819-3899-4005 &middot; <a href="mailto:sitepuandreas6@gmail.com">sitepuandreas6@gmail.com</a></span>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
