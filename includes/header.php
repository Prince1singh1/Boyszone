<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BoysZone | Men's & Kids' Wear</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Firebase SDK -->
    <script type="module">
      import { initializeApp } from "https://www.gstatic.com/firebasejs/12.8.0/firebase-app.js";
      import { getAnalytics } from "https://www.gstatic.com/firebasejs/12.8.0/firebase-analytics.js";
      import { getAuth, GoogleAuthProvider, signInWithPopup, signOut, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/12.8.0/firebase-auth.js";

      const firebaseConfig = {
        apiKey: "AIzaSyBpW_v9-g5A9O5u4H_LZFwWze4IkudV-sk",
        authDomain: "boys-zone-41c6a.firebaseapp.com",
        projectId: "boys-zone-41c6a",
        storageBucket: "boys-zone-41c6a.firebasestorage.app",
        messagingSenderId: "1046405445641",
        appId: "1:1046405445641:web:9efc46c4c81e57b00c60d8",
        measurementId: "G-C2NZ3PSRK1"
      };

      const app = initializeApp(firebaseConfig);
      const analytics = getAnalytics(app);
      const auth = getAuth(app);
      const provider = new GoogleAuthProvider();

      // Make globally accessible for other scripts
      window.fbAuth = auth;
      window.fbProvider = provider;
      window.fbSignIn = signInWithPopup;
      window.fbSignOut = signOut;
    </script>
</head>
<body>

<nav id="navbar">
    <a href="index.php" class="logo">BoysZone</a>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php?category=Men">Men</a></li>
        <li><a href="products.php?category=Kids">Kids</a></li>
    </ul>
    <div class="nav-icons">
        <a href="javascript:void(0)" id="search-toggle"><i class="fas fa-search"></i></a>
        <a href="cart.php" class="cart-icon">
            <i class="fas fa-shopping-bag"></i>
            <span id="cart-count">0</span>
        </a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i></a>
        <?php else: ?>
            <a href="login.php"><i class="fas fa-user-circle"></i></a>
        <?php endif; ?>
    </div>
</nav>

<div class="main-content">
