<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Selamat Datang - Digital Guest Book BPK DIY</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bpk-gold: #c5a56a;
      --bpk-dark-brown: #3e2723;
      --bpk-light-bg: #f5f5f5;
      --bpk-white: #ffffff;
      --gradient-bg: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      background: var(--gradient-bg);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      padding: 5px;
      overflow-x: hidden;
    }
    
    .welcome-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 25px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
      border: 1px solid rgba(255, 255, 255, 0.2);
      text-align: center;
      padding: 20px 10px;
      max-width: 700px;
      width: 100%;
      animation: slideInUp 0.8s ease-out;
      position: relative;
      overflow: hidden;
    }
    
    .welcome-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 6px;
      background: linear-gradient(90deg, var(--bpk-gold), var(--bpk-dark-brown), var(--bpk-gold));
      animation: shimmer 3s infinite;
    }
    
    @keyframes slideInUp {
      from { 
        opacity: 0; 
        transform: translateY(50px) scale(0.9); 
      }
      to { 
        opacity: 1; 
        transform: translateY(0) scale(1); 
      }
    }
    
    @keyframes shimmer {
      0%, 100% { opacity: 0.8; }
      50% { opacity: 1; }
    }
    
    .logo-container {
      position: relative;
      display: inline-block;
      margin-bottom: 10px;
      margin-top: 40px;
    }
    
    .logo-bpk {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      border: 4px solid var(--bpk-gold);
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }
    
    .logo-bpk:hover {
      transform: scale(1.05) rotate(5deg);
    }
    
    .welcome-title {
      color: var(--bpk-dark-brown);
      font-weight: 700;
      font-size: 2.2rem;
      margin-bottom: 10px;
      background: linear-gradient(45deg, var(--bpk-dark-brown), var(--bpk-gold));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    
    .welcome-subtitle {
      color: #666;
      font-size: 1.1rem;
      margin-bottom: 40px;
      font-weight: 400;
    }
    
    .button-group {
      display: flex;
      flex-direction: row;
      gap: 30px;
      justify-content: center;
      align-items: center;
      margin-top: 30px;
      flex-wrap: nowrap;
    }
    
    .btn-custom {
      padding: 16px 32px;
      font-weight: 600;
      font-size: 1rem;
      border-radius: 60px;
      text-decoration: none;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      border: 2px solid transparent;
      min-width: 170px;
      flex: 0 0 auto;
      position: relative;
      overflow: hidden;
    }
    
    .btn-custom::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s;
    }
    
    .btn-custom:hover::before {
      left: 100%;
    }
    
    .btn-public {
      background: linear-gradient(135deg, var(--bpk-dark-brown), #5d4037);
      color: var(--bpk-white);
      box-shadow: 0 8px 25px rgba(62, 39, 35, 0.3);
    }
    
    .btn-public:hover {
      transform: translateY(-5px) scale(1.05);
      box-shadow: 0 15px 35px rgba(62, 39, 35, 0.4);
      color: var(--bpk-white);
    }
    
    .btn-internal {
      background: linear-gradient(135deg, var(--bpk-white), #f8f9fa);
      color: var(--bpk-dark-brown);
      border: 2px solid var(--bpk-gold);
      box-shadow: 0 8px 25px rgba(197, 165, 106, 0.2);
    }
    
    .btn-internal:hover {
      background: linear-gradient(135deg, var(--bpk-gold), #d4b570);
      color: var(--bpk-white);
      transform: translateY(-5px) scale(1.05);
      box-shadow: 0 15px 35px rgba(197, 165, 106, 0.4);
    }
    
    .btn-icon {
      font-size: 1.2rem;
      transition: transform 0.3s ease;
    }
    
    .btn-custom:hover .btn-icon {
      transform: scale(1.2);
    }
    
    .footer-text {
      margin-top: 40px;
      font-size: 0.85rem;
      color: #888;
      font-weight: 400;
    }
    
    .decorative-elements {
      position: absolute;
      top: -50px;
      right: -50px;
      width: 100px;
      height: 100px;
      background: linear-gradient(45deg, var(--bpk-gold), transparent);
      border-radius: 50%;
      opacity: 0.1;
      animation: float 6s ease-in-out infinite;
    }
    
    .decorative-elements:nth-child(2) {
      top: auto;
      bottom: -30px;
      left: -30px;
      width: 60px;
      height: 60px;
      animation-delay: -3s;
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-20px) rotate(180deg); }
    }
    
    @media (max-width: 600px) {
      .welcome-card {
        padding: 40px 30px;
        margin: 10px;
      }
      
      .button-group {
        flex-direction: column;
        gap: 15px;
        flex-wrap: wrap;
      }
      
      .btn-custom {
        min-width: 100%;
      }
      
      .welcome-title {
        font-size: 1.8rem;
      }
      
      .welcome-subtitle {
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>

  <div class="welcome-card">
    <div class="decorative-elements"></div>
    <div class="decorative-elements"></div>
    
    <div class="logo-container">
      <img src="{{ asset('images/lambang-bpk.png') }}" class="logo-bpk" alt="Logo BPK">
    </div>
    
    <h1 class="welcome-title">Digital Guest Book</h1>
    <p class="welcome-subtitle">BPK RI Perwakilan Provinsi D.I. Yogyakarta</p>

    <div class="button-group">
      <a href="{{ route('guestbook.public') }}" class="btn-custom btn-public">
        <i class="bi bi-book-half btn-icon"></i>
        <span>Public Guest Book</span>
      </a>

      <a href="{{ route('guestbook.internal') }}" class="btn-custom btn-internal">
        <i class="bi bi-person-badge btn-icon"></i>
        <span>Internal Guest Book</span>
      </a>
    </div>

    <p class="footer-text">&copy; {{ date('Y') }} BPK RI Perwakilan Provinsi DIY. All rights reserved.</p>
  </div>

</body>
</html>