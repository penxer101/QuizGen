<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>QuizGEN</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
    html { scroll-behavior: smooth; }
    body { background: #d4c9ff; color: #333; overflow-x: hidden; }

    /* HEADER */
    header {
      position: fixed; top: 0; width: 100%;
      background: rgba(91, 51, 182, 0.95);
      color: white;
      display: flex; justify-content: space-between; align-items: center;
      padding: 15px 50px; z-index: 1000;
      backdrop-filter: blur(8px);
      transition: 0.3s;
    }
    header.scrolled { background: #4b2b9e; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    header .logo { font-weight: 700; font-size: 1.6rem; letter-spacing: 1px; }
    header nav a {
      color: white; text-decoration: none; margin: 0 15px; font-weight: 500; position: relative;
    }
    header nav a::after {
      content: ''; position: absolute; width: 0%; height: 2px; bottom: -3px; left: 0;
      background-color: #4a90e2; transition: width 0.3s;
    }
    header nav a:hover::after { width: 100%; }
    header .btn {
      padding: 8px 20px; border-radius: 25px; border: none; cursor: pointer;
      font-weight: 500; margin-left: 10px; transition: 0.3s;
    }
    header .btn-sign { background: transparent; border: 1px solid white; color: white; }
    header .btn-trial { background:#4a90e2; color:#fff; }
    header .btn:hover { transform: scale(1.05); }

    /* HERO */
    .hero {
      display: flex; align-items: center; justify-content: space-between;
      background: linear-gradient(135deg, #5b33b6, #7d4ed6);
      color: white; min-height: 100vh; padding-top: 120px; position: relative;
    }
    .hero .text { max-width: 600px; animation: fadeInLeft 1s ease forwards; opacity: 0; }
    .hero h1 { font-size: 3.5rem; margin-bottom: 20px; line-height: 1.2; }
    .hero p { font-size: 1.2rem; margin-bottom: 30px; text-align: left;}
    .hero .hero-buttons .btn { margin-right: 15px; border-radius: 30px; padding: 12px 25px; }

    /* Ocean Wave Divider */
    .wave-divider {
      position: relative;
      width: 100%;
      height: 120px;
      background: linear-gradient(135deg, #5a33b6ec, #7d4ed6);
    }
.wave-divider::before {
  content: "";
  position: absolute;
  left: 0;
  width: 100%;
  height: 120px;
  background: url('data:image/svg+xml;base64,PHN2ZyBmaWxsPSIjZmZmIiB2aWV3Qm94PSIwIDAgMTYwMCAxMDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHBhdGggZD0iTTAgNjBjMTUwIDAgMTUwLTYwIDMwMC02MHMxNTAgNjAgMzAwIDYwIDE1MC02MCAzMDAtNjAgMTUwIDYwIDMwMCA2MCAxNTAtNjAgMzAwLTYwIDE1MCA2MCAzMDAgNjAgMTUwLTYwIDMwMC02MFMxNTAwIDYwIDE2MDAgNjB2NDBIMHoiIGZpbGw9IiNmZmYiLz48L3N2Zz4=') no-repeat center bottom;
  background-size: cover;
}


    /* Computer Illustration */
    .computer {
      position: relative; width: 460px; height: 300px;
      background: #f8f8ff; border-radius: 10px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      overflow: hidden; animation: float 5s ease-in-out infinite;
    }
    .computer::before {
      content: ''; position: absolute; width: 100%; height: 15px;
      top: 0; left: 0; background: #e3e3f7;
      border-top-left-radius: 10px; border-top-right-radius: 10px;
    }
    .screen { position: absolute; top: 20px; left: 20px; right: 20px; bottom: 20px; background: white; border-radius: 8px; overflow: hidden; }
    .sidebar { position: absolute; top: 0; left: 0; width: 70px; height: 100%; background: #5b33b6; }
    .sidebar div { width: 30px; height: 30px; margin: 20px auto; border-radius: 6px; background: #7d4ed6; animation: blink 2s infinite alternate; }
    .window { position: absolute; top: 15px; left: 90px; right: 15px; bottom: 15px; background: #f3f0ff; border-radius: 8px; padding: 15px; }
    .window .line { width: 80%; height: 10px; background: #d4c9ff; margin: 10px 0; border-radius: 4px; animation: slideIn 3s infinite ease-in-out; }
    .window .line:nth-child(2){ width: 50%; animation-delay: 0.6s; }
    .window .line:nth-child(3){ width: 65%; animation-delay: 1.2s; }

    .base { width: 200px; height: 20px; background: #ccc; margin: 15px auto 0; border-radius: 10px; position: relative; }
    .base::after { content: ''; position: absolute; width: 80px; height: 10px; bottom: -10px; left: 60px; background: #aaa; border-radius: 5px; }

    /* Section Base Styles */
    section { padding: 100px 60px; position: relative; overflow: hidden; height: 520px;}

    /* Background Waves / Illustrations */
    .section-bg {
      position: absolute; top: 0; left: 0; width: 100%; height: 100%;
      opacity: 0.08; background-repeat: no-repeat; background-size: 40%;
      background-position: right bottom; pointer-events: none;
    }
    #overview { background: linear-gradient(180deg, #ffffff, #ffffff); }
    #how-to-use { background: linear-gradient(180deg, #ffffff, #eef3ff); }
    #features { background: linear-gradient(180deg, #eef3ff, #ffffff); }
    #get-started { background: linear-gradient(180deg, #ffffff, #f4f0ff); }

    #overview .section-bg { background-image: url('https://img.freepik.com/premium-photo/flat-ai-driven-virtual-reality-elements-abstract-vector-with-immersive-patterns-digital-interf_980716-560922.jpg?semt=ais_incoming&w=740&q=80'); }
    #how-to-use .section-bg { background-image: url('https://cdn3d.iconscout.com/3d/premium/thumb/product-development-3d-icon-png-download-2409430@0.png'); }
    #features .section-bg { background-image: url('https://cdn3d.iconscout.com/3d/premium/thumb/business-development-3d-icon-png-download-2409431@0.png'); }
    #get-started .section-bg { background-image: url('https://img.freepik.com/premium-photo/premium-quality-vector-images-illustration-3d-images_1266756-1091.jpg?semt=ais_hybrid&w=740&q=80'); }

    /* Section Animations */
    [data-animate] { opacity: 0; transform: translateY(40px); transition: all 0.8s ease; }
    [data-animate].visible { opacity: 1; transform: translateY(0); }

    /* Typography */
    h2 { font-size: 2.5rem; color: #5b33b6; margin-bottom: 25px; text-align: center; }
    p { font-size: 1.1rem; color: #555; text-align: center; max-width: 800px; margin: 0 auto; line-height: 1.7; }

    /* FEATURES GRID */
    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
      margin-top: 40px;
    }
    .feature-card {
      background: #fff; padding: 25px; border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.05);
      transition: all 0.3s ease; position: relative;
    }
    .feature-card:hover { transform: translateY(-10px); box-shadow: 0 12px 25px rgba(0,0,0,0.1); }
    .feature-card h3::before { content: '✨ '; font-size: 1.4rem; }

    /* CTA */
    .get-started button {
      background: linear-gradient(90deg, #5b33b6, #4a90e2);
      border: none; border-radius: 30px;
      padding: 12px 30px; color: white; font-weight: 600;
      cursor: pointer; transition: transform 0.3s;
      display: block; margin: 30px auto 0;
    }
    .get-started button:hover { transform: scale(1.1); }

    footer { background: #5b33b6; color: white; text-align: center; padding: 25px 50px; }

    @keyframes fadeInLeft { from { opacity: 0; transform: translateX(-40px); } to { opacity: 1; transform: translateX(0); } }
    @keyframes slideIn { 0%,100% { transform: scaleX(0.8); opacity: 0.6; } 50% { transform: scaleX(1); opacity: 1; } }
    @keyframes blink { 0%,100% { opacity: 0.4; } 50% { opacity: 1; } }
    @keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }

    @media (max-width: 900px) {
      .hero { flex-direction: column; text-align: center; padding-top: 100px; }
      .computer { margin-top: 40px; width: 90%; }
      header { flex-direction: column; }
      header nav { margin: 10px 0; }
    }

    .how-to-use {
  background: linear-gradient(180deg, #f8f6ff 0%, #ffffff 100%);
  text-align: center;
  position: relative;
  z-index: 1;
  height: 700px
}

.how-to-use .intro {
  max-width: 700px;
  margin: 0 auto 40px auto;
  color: #555;
  font-size: 1.1rem;
}

.steps {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
  gap: 30px;
  margin-top: 40px;
}

.step {
  background: #fff;
  padding: 30px 20px;
  border-radius: 20px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
  transition: all 0.3s ease;
  position: relative;
}

.step:hover {
  transform: translateY(-10px);
  box-shadow: 0 15px 30px rgba(91, 51, 182, 0.15);
}

.step .icon {
  font-size: 2.5rem;
  background: linear-gradient(135deg, #5b33b6, #7d4ed6);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  margin-bottom: 15px;
  animation: float 4s ease-in-out infinite;
}

.step h3 {
  font-size: 1.2rem;
  color: #4b2b9e;
  margin-bottom: 10px;
}

.step p {
  color: #555;
  font-size: 1rem;
  line-height: 1.5;
}

@media (max-width: 768px) {
  .steps { grid-template-columns: 1fr; }
}

.features {
  background: linear-gradient(180deg, #f9f6ff 0%, #ffffff 100%);
  text-align: center;
  position: relative;
  z-index: 1;
  height: 700px
}

.features .intro {
  max-width: 750px;
  margin: 0 auto 50px auto;
  font-size: 1.1rem;
  color: #555;
  line-height: 1.6;
}

.features-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 30px;
}

.feature-card {
  background: #fff;
  padding: 35px 25px;
  border-radius: 20px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
}

.feature-card:hover {
  transform: translateY(-12px);
  box-shadow: 0 15px 35px rgba(91, 51, 182, 0.15);
}

.feature-card .icon {
  font-size: 2.8rem;
  margin-bottom: 15px;
  background: linear-gradient(135deg, #5b33b6, #4a90e2);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  animation: float 5s ease-in-out infinite;
}

.feature-card h3 {
  color: #4b2b9e;
  font-size: 1.3rem;
  margin-bottom: 12px;
  font-weight: 600;
}

.feature-card p {
  color: #555;
  font-size: 1rem;
  line-height: 1.6;
}

/* Optional floating icons background */
.features::before {
  content: "";
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background-image: url('https://cdn3d.iconscout.com/3d/premium/thumb/education-3d-illustration-5889045-5038716.png');
  background-repeat: no-repeat;
  background-position: right bottom;
  background-size: 300px;
  opacity: 0.07;
  pointer-events: none;
}

.get-started {
  position: relative;
  overflow: hidden;
  text-align: center;
  color: #fff;
  padding: 100px 20px;
  z-index: 1;
  height: 550px
}

.get-started .content {
  max-width: 700px;
  margin: 0 auto;
  position: relative;
}

.get-started .rocket {
  font-size: 3.5rem;
  margin-bottom: 15px;
  animation: float 4s ease-in-out infinite;
}

@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
}

.get-started h2 {
  font-size: 2.2rem;
  margin-bottom: 15px;
  font-weight: 700;
  letter-spacing: 0.5px;
}

.get-started p {
  font-size: 1.1rem;
  color: #5b33b6;
  line-height: 1.6;
  margin-bottom: 40px;
}

.get-started .cta-btn {
  background: #fff;
  color: #5b33b6;
  font-weight: 600;
  font-size: 1.1rem;
  border: none;
  border-radius: 50px;
  padding: 15px 40px;
  box-shadow: 0 10px 30px rgba(255, 255, 255, 0.2);
  transition: all 0.3s ease;
  cursor: pointer;
}

.get-started .cta-btn:hover {
  background: #f3e8ff;
  transform: scale(1.05);
  box-shadow: 0 15px 35px rgba(255, 255, 255, 0.35);
}


  </style>
</head>
<body>

  <header id="navbar">
    <div class="logo">QuizGEN</div>
    <nav>
      <a href="#overview">Overview</a>
      <a href="#how-to-use">How to Use</a>
      <a href="#features">Features</a>
      <a href="#get-started">Get Started</a>
    </nav>
    <div>
      <button class="btn btn-sign" onclick="window.location.href='Signup.php'">Sign In</button>
      <button class="btn btn-trial" onclick="window.location.href='Login.php'">Log In</button>
    </div>
  </header>

  <!-- HERO -->
  <section class="hero">
    <div class="text">
      <h1>Turn Learning into an Adventure 🚀</h1>
      <p style="color: #eef3ff;">QuizGEN makes education fun. Instantly generate customized quizzes, challenges, and learning quests that keep students engaged and motivated.</p>
      <div class="hero-buttons">
        <button class="btn btn-trial" onclick="window.location.href='Login.php'">Try QuizGEN</button>
      </div>
    </div>
    <div class="computer floating">
      <div class="screen">
        <div class="sidebar"><div></div><div></div><div></div></div>
        <div class="window"><div class="line"></div><div class="line"></div><div class="line"></div></div>
      </div>
      <div class="base"></div>
    </div>
  </section>

  <!-- WAVE DIVIDER -->
  <div class="wave-divider"></div>

  <!-- OVERVIEW -->
  <section id="overview" data-animate>
    <div class="section-bg"></div>
    <h2>💡 QuizGEN Overview</h2>
    <p>As digital learning tools gain popularity, automating the development of assessments is becoming increasingly necessary to improve efficiency, productivity, and scalability in education (Hurix Digital, 2024).
      QuizGen aims to improve teacher efficiency, reduce manual preparation time, and enhance the overall quality of educational materials. By providing an organized, AI-powered approach, QuizGen empowers teachers to focus more on instruction and student engagement rather than the burdens of manual test preparation. </p>
  </section>

  <!-- HOW TO USE -->
<!-- HOW TO USE -->
<section id="how-to-use" class="how-to-use" data-animate >
  <div class="section-bg" style="background-position: left bottom;"></div>
  <h2>🧭 How to Use QuizGEN</h2>
  <p class="intro">Get started in four simple steps and see how fast you can create interactive learning experiences!</p>

  <div class="steps">
    <div class="step">
      <div class="icon">👤</div>
      <h3>1️⃣ Create an Account</h3>
      <p>Sign up for free and access your personalized teacher dashboard.</p>
    </div>

    <div class="step">
      <div class="icon">📚</div>
      <h3>2️⃣ Choose or Upload a Question Bank</h3>
      <p>Pick from ready-made topics or upload your own set of questions with one click.</p>
    </div>

    <div class="step">
      <div class="icon">⚙️</div>
      <h3>3️⃣ Customize Your Quiz or Challenge</h3>
      <p>Adjust difficulty, style, and timing — QuizGEN tailors it all automatically for your learners.</p>
    </div>

    <div class="step">
      <div class="icon">📊</div>
      <h3>4️⃣ Assign & Track Progress</h3>
      <p>Share quizzes instantly and monitor live performance analytics in real time.</p>
    </div>
  </div>
</section>


  <!-- FEATURES -->
<!-- FEATURES -->
<section id="features" class="features" data-animate>
  <div class="section-bg"></div>
  <h2>⚙️ Powerful Features that Empower Educators</h2>
  <p class="intro">
    QuizGEN is built to make teaching smarter, faster, and more engaging. Here’s how we help teachers bring learning to life:
  </p>

  <div class="features-grid">
    <div class="feature-card">
      <div class="icon">📤</div>
      <h3>My Uploads</h3>
      <p>Allow teachers to easily upload and manage their own learning modules — no tech expertise required!</p>
    </div>

    <div class="feature-card">
      <div class="icon">🎯</div>
      <h3>Smart Quiz Customization</h3>
      <p>Choose your preferred question type, difficulty level, and number of items — all within seconds.</p>
    </div>

    <div class="feature-card">
      <div class="icon">📈</div>
      <h3>Data-Driven Insights</h3>
      <p>Gain valuable analytics that show student progress and align assessments with your teaching goals.</p>
    </div>
  </div>
</section>


  <!-- GET STARTED -->
<section id="get-started" class="get-started" data-animate>
  <div class="section-bg" style="background-position: left bottom;"></div>

  <div class="content">
    <div class="rocket">🚀</div>
    <h2>Get Started Today</h2>
    <p>
      Sign up now and experience a smarter way to teach.  
      Make learning interactive, fun, and effective with <strong>QuizGEN</strong>.
    </p>
    <button class="cta-btn" onclick="window.location.href='Login.php'">Start Your Free Trial ✨</button>
  </div>
</section>


  <footer>&copy; 2025 QuizGEN. All rights reserved.</footer>

  <script>
    window.addEventListener("scroll", () => {
      const navbar = document.getElementById("navbar");
      navbar.classList.toggle("scrolled", window.scrollY > 50);
    });

    const elements = document.querySelectorAll("[data-animate]");
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => { if (entry.isIntersecting) entry.target.classList.add("visible"); });
    }, { threshold: 0.2 });
    elements.forEach(el => observer.observe(el));
  </script>
</body>
</html>
