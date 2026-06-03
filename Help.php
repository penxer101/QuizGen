<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>QuizGen Help Center</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary: #2e1d42;
      --primary-light: #432b63;
      --text-dark: #111827;
      --text-muted: #6b7280;
      --bg-light: #f9fafb;
      --white: #ffffff;
    }

    .sidebar.collapsed ~ .content {
      margin-left: 80px;
    }

    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background-color: var(--bg-light);
      color: var(--text-dark);
      display: flex;
    }

    .content {
      flex: 1;
      display: flex;
      flex-direction: column;
      margin-left: 250px;
      min-height: 100vh;
      padding-bottom: 40px;
      transition: margin-left 0.3s ease;
    }

    .header {
      background-color: var(--white);
      padding: 18px 32px;
      border-bottom: 1px solid #e5e7eb;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 10;
      box-shadow: 0 1px 4px rgba(0,0,0,0.04);
    }

    .vault-title {
      font-size: 22px;
      font-weight: 700;
      color: #2e1d42;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .search-bar {
      display: flex;
      align-items: center;
      background: #f3f4f6;
      border-radius: 8px;
      padding: 8px 14px;
      width: 300px;
    }

    .search-bar input {
      border: none;
      background: transparent;
      outline: none;
      flex: 1;
      font-size: 14px;
      color: var(--text-dark);
    }

    .help-container {
      padding: 40px 60px;
    }

    .help-intro {
      text-align: center;
      margin-bottom: 40px;
    }

    .help-intro h2 {
      font-size: 28px;
      font-weight: 700;
      color: var(--primary);
    }

    .help-intro p {
      color: var(--text-muted);
      max-width: 600px;
      margin: 10px auto 0;
    }

    .help-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 24px;
    }

    .help-card {
      background: var(--white);
      border-radius: 12px;
      padding: 24px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.05);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      cursor: pointer;
      text-align: center;
    }

    .help-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 5px 12px rgba(0,0,0,0.08);
    }

    .help-card i {
      font-size: 28px;
      color: var(--primary);
      margin-bottom: 14px;
    }

    .help-card h3 {
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 10px;
    }

    .help-card p {
      font-size: 14px;
      color: var(--text-muted);
      line-height: 1.6;
    }

    /* Dynamic Detail Box */
    .detail-box {
      display: none;
      background: var(--white);
      border-radius: 12px;
      padding: 24px 28px;
      margin-top: 30px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.05);
      animation: fadeIn 0.3s ease forwards;
    }

    .detail-box h3 {
      color: var(--primary);
      margin-bottom: 10px;
    }

    .detail-box p {
      color: var(--text-muted);
      line-height: 1.6;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(5px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* FAQ */
    .faq-section {
      margin-top: 60px;
    }

    .faq-section h2 {
      font-size: 24px;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 20px;
      text-align: center;
    }

    details {
      background: var(--white);
      border-radius: 10px;
      padding: 16px 20px;
      margin-bottom: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
      transition: all 0.2s ease;
    }

    summary {
      font-weight: 600;
      cursor: pointer;
    }

    details[open] {
      background: #f9f7ff;
      border: 1px solid var(--primary-light);
    }

    details p {
      margin-top: 8px;
      color: var(--text-muted);
      font-size: 14px;
    }

  </style>
</head>

<body>
  <?php include 'sidebar.php'; ?>

  <div class="content">
    <div class="header">
      <div class="vault-title"><i class="fas fa-circle-question"></i>Help Center</div>
      <div class="search-bar">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Search topics...">
      </div>
    </div>

    <div class="help-container">
      <div class="help-intro">
        <h2>Welcome to QuizGen Help Center</h2>
        <p>Need assistance? You’re in the right place. Explore guides, FAQs, and tips to make the most out of QuizGen.</p>
      </div>

      <div class="help-grid">
        <div class="help-card" data-topic="vaults">
          <i class="fa-solid fa-vault"></i>
          <h3>Vaults</h3>
          <p>Learn how to create and manage vaults effectively.</p>
        </div>

        <div class="help-card" data-topic="quizzes">
          <i class="fa-solid fa-layer-group"></i>
          <h3>Cards & Quizzes</h3>
          <p>Understand how to generate quizzes and flashcards using AI tools.</p>
        </div>

        <div class="help-card" data-topic="analytics">
          <i class="fa-solid fa-chart-pie"></i>
          <h3>Analytics</h3>
          <p>Track your progress and performance with detailed insights.</p>
        </div>

        <div class="help-card" data-topic="favorites">
          <i class="fa-solid fa-star"></i>
          <h3>Favorites</h3>
          <p>Access your favorite vaults and quizzes quickly and easily.</p>
        </div>

        <div class="help-card" data-topic="account">
          <i class="fa-solid fa-user-shield"></i>
          <h3>Account & Security</h3>
          <p>Manage your profile, password, and privacy settings.</p>
        </div>

        <div class="help-card" data-topic="getting-started">
          <i class="fa-solid fa-circle-question"></i>
          <h3>Getting Started</h3>
          <p>Learn the basics to get started with QuizGen.</p>
        </div>
      </div>

      <!-- Dynamic detail content -->
      <div id="detail-content" class="detail-box"></div>

      <div class="faq-section">
        <h2>Frequently Asked Questions</h2>
        <details>
          <summary>How do I create a vault?</summary>
          <p>Go to your Vaults page, click “Create Vault,” fill out the subject details, and hit save. Your new vault will appear instantly.</p>
        </details>
        <details>
          <summary>How can I generate quiz questions?</summary>
          <p>Inside a vault, click “Generate Questions.” The system will analyze your data and produce relevant, well-structured questions.</p>
        </details>
        <details>
          <summary>Can I share my vaults?</summary>
          <p>Currently, vaults are private to each user. Sharing features will be added in a future update.</p>
        </details>
        <details>
          <summary>What if I forget my password?</summary>
          <p>Click “Forgot Password” on the login page and follow the reset link sent to your email.</p>
        </details>
        <details>
          <summary>Who can I contact for support?</summary>
          <p>You can reach out via the in-app feedback option or contact our support team at <strong>support@quizgen.ph</strong>.</p>
        </details>
      </div>
    </div>
  </div>

  <script>
    const helpCards = document.querySelectorAll('.help-card');
    const detailBox = document.getElementById('detail-content');

    const helpTopics = {
      'vaults': {
        title: 'Managing Vaults',
        text: 'Vaults are your subject containers. Use them to organize quizzes and flashcards by topic or module. To create a vault, click “New Vault,” enter details, and save. You can also rename or delete vaults anytime.'
      },
      'quizzes': {
        title: 'Cards & Quizzes',
        text: 'Generate AI-powered quizzes or flashcards directly from your content. Select a vault, upload your material, and hit “Generate.” Review and refine before saving to your vault.'
      },
      'analytics': {
        title: 'Using Analytics',
        text: 'View your progress charts, quiz scores, and study trends from the Analytics tab. It helps identify strengths and areas for improvement.'
      },
      'favorites': {
        title: 'Favorites',
        text: 'You can mark any vault or quiz as a favorite by clicking the ⭐ icon. Access them instantly from your Favorites page for quick review.'
      },
      'account': {
        title: 'Account & Security',
        text: 'You can update your profile, email, or password in the Account section. Make sure to enable 2FA when available for extra protection.'
      },
      'getting-started': {
        title: 'Getting Started with QuizGen',
        text: 'Begin by creating a Vault, adding your study materials, and letting the AI generate quizzes. Explore the sidebar to access Vaults, Favorites, and Analytics easily.'
      }
    };

    helpCards.forEach(card => {
      card.addEventListener('click', () => {
        const topic = card.getAttribute('data-topic');
        const info = helpTopics[topic];
        detailBox.style.display = 'block';
        detailBox.innerHTML = `
          <h3>${info.title}</h3>
          <p>${info.text}</p>
        `;
        detailBox.scrollIntoView({ behavior: 'smooth' });
      });
    });
  </script>
</body>
</html>
