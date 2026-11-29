<?php
session_start();
if (!isset($_SESSION['cid'])) {
    header("Location: Login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Waxing Services - Glow Byte</title>

  <style>
    /* ===== ORIGINAL CSS (UNCHANGED) ===== */
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background-color: #fff8f5;
      color: #333;
    }

    header {
      position:sticky;
      top:0;
      background:#ff007f;
      padding:15px 40px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      z-index:10;
    }

    .header-left{
      display:flex;
      align-items:center;
      gap:10px;
    }

    .header-left h1{
      color:#fff;
      font-size:24px;
      font-weight:700;
    }

    .portal-text{
      font-size:13px;
      color:rgba(255,255,255,0.9);
    }

    .header-right{
      display:flex;
      align-items:center;
      gap:30px;
    }

    .nav-link{
      color:#fff;
      text-decoration:none;
      font-weight:600;
    }

    .logout-btn{
      background:rgba(255,255,255,0.15);
      padding:8px 14px;
      border-radius:8px;
      color:#fff;
      text-decoration:none;
      font-weight:600;
    }

    .services-header {
      text-align: center;
      padding: 40px 20px;
      background: linear-gradient(to right, #ff007f, #ff66a3);
      color: white;
    }

    .services {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 25px;
      padding: 50px;
    }

    @media (max-width: 900px) {
      .services { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 600px) {
      .services { grid-template-columns: 1fr; }
    }

    .service-card {
      background: white;
      border-radius: 18px;
      overflow: hidden;
      box-shadow: 0px 6px 20px rgba(0,0,0,0.08);
      text-align:center;
      padding-bottom:15px;
    }

    .service-card img {
      width: 100%;
      height: 240px;
      object-fit: cover;
    }

    .service-content h3 {
      color: #ff007f;
      margin: 12px 0;
      font-size: 1.6rem;
    }

    .price {
      font-size: 1.2rem;
      font-weight: bold;
      margin: 8px 0;
    }

    .book-btn {
      margin-top:10px;
      padding:8px 16px;
      background:#ff007f;
      color:white;
      border:none;
      border-radius:8px;
      cursor:pointer;
      font-weight:600;
    }

    footer {
      background:#ff007f;
      color:white;
      text-align:center;
      padding:20px;
      margin-top:40px;
    }
  </style>
</head>

<body>

  <header>
  <div class="header-left">
    <h1>Glow Byte</h1>
    <span class="portal-text">Customer Portal</span>
  </div>

  <div class="header-right">
    <a href="cart.php" class="nav-link">
      🛒 Cart
    </a>

    <a href="customer.php" class="nav-link">
      Dashboard
    </a>

    <a href="Logout.php" class="logout-btn">
      Log Out
    </a>
  </div>
</header>

<div class="services-header">
  <h2>Waxing Services</h2>
  <p>Professional waxing for smooth and silky skin</p>
</div>

<section class="services">

<!-- FULL BODY WAX -->
<div class="service-card">
    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRRFoe4hZbuH5csqz29EoMmmXN_pP-nqfZrCA&s" alt="Full Body Wax">
  <div class="service-content">
    <h3>Full Body Wax</h3>
    <p>Complete waxing service for arms, legs, back, and body.</p>
    <div class="price">₹2500</div>

    <form action="addCart.php" method="POST">
      <input type="hidden" name="product_name" value="Full Body Wax">
      <input type="hidden" name="price" value="2500">
      <input type="hidden" name="quantity" value="1">
      <button class="book-btn">Add to Cart 🛒</button>
    </form>
  </div>
</div>

<!-- ARMS WAX -->
<div class="service-card">
    <img src="data:image/jpeg;base64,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" alt="Arms Wax">
  <div class="service-content">
    <h3>Arms Wax</h3>
    <p>Removes hair from arms for a clean and smooth look.</p>
    <div class="price">₹500</div>

    <form action="addCart.php" method="POST">
      <input type="hidden" name="product_name" value="Arms Wax">
      <input type="hidden" name="price" value="500">
      <input type="hidden" name="quantity" value="1">
      <button class="book-btn">Add to Cart 🛒</button>
    </form>
  </div>
</div>

<!-- LEGS WAX -->
<div class="service-card">
    <img src="data:image/jpeg;base64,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" alt="Legs Wax">
  <div class="service-content">
    <h3>Legs Wax</h3>
    <p>Silky smooth legs after professional waxing.</p>
    <div class="price">₹700</div>

    <form action="addCart.php" method="POST">
      <input type="hidden" name="product_name" value="Legs Wax">
      <input type="hidden" name="price" value="700">
      <input type="hidden" name="quantity" value="1">
      <button class="book-btn">Add to Cart 🛒</button>
    </form>
  </div>
</div>

<!-- BACK WAX -->
<div class="service-card">
    <img src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAkGBw8PEBUQDw8QFQ8VFRUQDxUQFQ8PEBUQFRUWFhUVFRUYHSggGBolGxUVITEhJSktLi4uFx8zODMtNygtLi0BCgoKDg0OGhAQGi0fICItLSsrLS4tLS0tLSsvLS0rLS0tLS0tLS0tLS0tLS0rLS0tLS0tLS0tLS0tLS0tLS0tLf/AABEIAKgBLAMBIgACEQEDEQH/xAAbAAABBQEBAAAAAAAAAAAAAAABAAIDBAUGB//EADkQAAIBAgQDBQcCBQQDAAAAAAABAgMRBBIhMQVBcSJRYYGRBhMyobHB0UJSIzNykvAUFWLhB3OC/8QAGgEAAgMBAQAAAAAAAAAAAAAAAAECAwQFBv/EACcRAAICAQQCAQQDAQAAAAAAAAABAhEDBBIhMUFRIhMyQmEUgcFx/9oADAMBAAIRAxEAPwD0GjrY0qErGZRexo4dehTFl0kadCfImKlN21LOdWvcsKhwiH/Ux8fkMqYj9tvNic4ktkieU0t2UMTxWEPFc7b2KuLw1eptUhbrL8Gf/tOIzXcqWXl2n+O+5lyZsn4o14sGP8pHU3urrbl0IMV8EukirwjEXTpS+KG3jH/os4z4JdGaNylC0ZnDbOmec8Xj7yM4/uyr+7S/rYwvaqagrctIrokr/Q6NK8vOL/teY5H2meevGm3pe/SUnt6Hn0+eTvJeixwmWWpTT5xzvzcF95egcXO1WP8A7Ne7Wz+5Hgm3WUv2ulS6auUl8h3FIP3kPGb+WX7JkX2Ojf4Jj4UqWX9WaV0rX1k39zouFqUu0342/wA6GF7P4RTvNrRzuv8AOrZ1NFKK0Oph+1HMzfc0XYyHznpf1MnGcVpUtJSvP9q1l6cvMw8bj6tfRvLT/auf9T5/Qnk1EY8eSOPTSn+kavE+JOfYpPs7Skrq/gvDxKNKCWiGUdixGJjc3J2zZGCgqQnoTUmDIPpwGuwZPTIXh5TxMYrZpLpu38iemWMDh5zqKa0jF6vpyXeXQjuaRTKexN/o08Nw6nTebVy5XtZdEi4IR1IxUeEcmUnJ2xCAIYhAEAAEBiAAgAYWNYANZHIlZHIBMgmiBosTIWhETLptlqnUfeVqUW3aKuzRw+FtrLV936V+TLZ0izhZNq725DsRisvK/wBBlWrGCvKV/QpSxqqPR2RGeXxY8eK3dFqONhzsMtSk7qUl0at80VsThqVTeTjLvg0vk9DPr8NxEP5VSFRd1vdz+bafqilzl6svjCD80bU8PmXYrOPVKX4MrHVqlBpTqxlGTsmr3v4oyP8AcKlOWWrmpv8A5Jrd2Vu/yBxly92p3vaUH6yS+5TPJa4VM0QxOL5dr/n+m/wiE3iIuO2spP8A45Wvq0dJUjdeRy3BcVZwl45X0eh1cXdXRt0tbGc/WXvOBrYR06zT2vK3S6T+3qcTxanmxcm9rtv+lJW/zxPW+OYHN21bv6SX5Wnoef4/hjblK2rtHyUvxY5epxPHKkdPS5VONsxeDaRzvedWc14KEG/q/maHEYdqEn+nV+cUkvVjFhFTpxV9LOlG2us5pSfW0G/Mbxut2JLm0mvBrRfn/wCTNe6RorizYwPG8PhqUYOeaaWsafblm5q+y82V8V7QYms7Q/hU3+3Wo14y5eVjluFYdtnTUMPoaZZpfaiiOGP3MkwVHnzNOnT0uV8NCxfUea80VpkmMjoWaUipiHZZuQ2liETUqYtto1YskSKNGrcuU5FsZWVSVD6nw2W77tzY4DhJUqdpc3dJ8kZmHdpxfivqdIb9LFcyOfqptLb7CAQjaYRACAAEAQAEJjWEDAAMDEwMAAxjHMawAimQsnkQsREhhKEFa6S5976lfEcTSVomXxLFc0+vnzKSxPqciWZ9HcjiS7JcdiqkuZDQrTfPlyDFNlLilRxWSnpPvWjXfYpa8miHo0avEVTSlNpJ6Nvk+V/AsYTimuk467apnE4vAVWlbNKezk25NX1b18l5s1vZ3h86N1JyeZ5m3dyva3mtBpvwTlCNWTe1uOTqYfNbNnlKLa2WWz15bou8QblhZJO0uzZre+ZWsWZez1TE1otxywhGyc01q3dtLnyLmL9n5ZoKnNyppap5YrP+7p4eBP6c3zRX9XGqjZT4RGfZjzurvpuzsqM2tSjhcDGmrLfv8S7TRtwY3BHP1GVZHwWm1JW9Uctx3BpXUN3e1++1rnRKRncW4e6icqb/AIluypN5W/sGpjvhwrZHTS2T5dI8/wAdKMWoL4aaST75Wtf0XzMutRlWn/x26xWxoU+HVp1pU61OVKMHmrSnpdPaMXs0+9X23NajQVSWWjG/K6X0OFDHNO32d2Uo1wZuBwCXI2KFA2sB7PPeo7eC1frsjbp4OlQg5RirpXu9X6m/Ho5y5lwc/LrIp1Hk454ez2J4It1KTbb3b1fUglGxTtot3WNWF948qXxaebNKHsnTUf5ss3RZb9CLhv8AMh/UjqDoaXDCcW5KzDqs+SEkoujlp+z1WPwyjJf2v0ZJT4TXW8V6xOlEX/w8fgz/AM3L5oysFwySkpTtpqktdfE1RAL4QUFSKJ5JTdsIBCJkBAEABCAIDABMAmNbABMDE2NbEAmxrYmxrYCGyImSSI2IRxVaWZf5qnyZDh1rZ3vur935NXhnBKmISl8MFezf6vBd63LFThbpu8ou627v+zixxTq64PQPLC9t8lKXZXfP9KW66kVHAS+KW779F0LtSElzfzGRiyWzkN5JhcHFS7Tfloa1PGKNlHbkZ9KMijSxXb7St3k72dCrf2dfQrZlckOb/wBxUGnmskXuH8do1nkbyz5X2l0ff4GrHmi+H2Y8mGS5S4NRsfFkOYkiy2yigt6kkWRsV7EU6JUOr0IVFlnCMl3SSf1IMPg1SqKNKlFUnfM1unbS6J4yJYslSbsSk0q8E6iVuKfymu9pfO/2LNKfIr4qopyUE9ruXPXl9yWR/Fr2Qxr5J+jMp4RWI6+Dua8o6aEXu7eJkeJdGtZX2ZXD6DjVjm7zoClKBJGu1vZ/IuwNQVMozxlkdosiIY4hc9CVM1KSfRllFx7CIAhkRCAAACBiuC4AIDYLgYAJgEAQAYGJgYABjWFjWAgMjY9jBCNCEUlZKyWiS0SQ6UU91cCCIvK8+H0n+n0GLhdLuZcER2R9Et8vZFTwtOO0V9Tl/afAZKnvIrsz3tsp8/Xf1OtK+Pwyq05QfNaeElsyvLiU4UizDlcJ2zyzFYxReWpp4vRevIdRcJbSV1uP4lhc91OPaTcWn4d6KPs5wjNjadOU7U5PXxUbyUeull1OWlbo7fCi5HW8O4rVo9itGbhtqmpx6X36HRYbFQqLNCSa573XVcjVv3nPYhxU3OKSl3x0v17ze4vFVu0cpSjmtpUzVUx90zNwmNjUeXae9uT6FqSLE7VoqlFp0yaSaM/HYz3avKVkt/wZ3GuMKj2INzqvaKei/qfJGbgMNUqy95Xm5T5LaEfCK5GfNnr4rs1YcF/J9G5hOLVKqsouMXor/E/wa2Cp5epn0KeRabs06TI4W27k7Ys1JVFUiw0/wNS7wqQ1s1ujKgNDJRHOQxzIOiasa4hjO2xFOoROoQ310WbLXJoQrJ7j7mWqhdw1bMrc19DRizbuGZc2Hbyia4rguAvM4bgbEAQCAIAAIAgMAAwBGgITGsLGsQgMmowViBiUmgY0XUG41MNyJcOuEbcIwCIAQAxPaLhinB1YL+IleVv1RX3RxNeltKDtJNSVt01qn4HqJwnF+G+4qSSTyPtRfLK72j5WMGqxc7kdPQZvwf8AR1WA4j77CqtpmcbTtymtJL1MWtPch9mm1hKvd77T+yFxVJCyTckm/QRxqE5JeyjObz6PXw3NqGNnKFm+W/NmGviNaiux5FWOTVlmVJ1Zl4fC9tye7Zt4amkirRgWovTzKeix8linK7L9KXMzaMi3CpoX4mUZYlzOBzK3vRsqpd9Qp+mTuZHOoQOoRyqEHkLFjJJTI3MilIZmKXIuUSxnJcPWyyT5bPoU1IcpEoTp2QnC1RuiIsNPNFPy9CQ6ydqzjNU6CAAhiEAQLgAgCAwEJgYgAAGNYWNYhCjuWchXpysy4mRaLcYxMKZEmOTESJLhuMTDcdgPuG4y4bjAcYftNhKtVR91By3TtbTu36s2rhuQnBTjTLMWR45qS8GL/of9NhI0/wBV802uc3q/x5GRudJxv+S+qOcpbMx5klKl6NuCTknJ9tlNrU1aa7BnKOppr4fQph5Lp+BmyB7zcbOXIiepnm/RbFFqlVLEKmhRyEnvCUG12KSTLTqg94Vc4c5JyFtLGcbmIlIbmFY6JcwrkeYcmKwH3EmNTDcYmanDp6NeZcuZfDZ9q3en+TSudXTyvGjj6lbcjCAVwXLzPYbgBcABYQBgrhqQsIBjAxAYCAxrC2MbAANksMTZWIGyNsQJ0XYsemRxLFKi3uQReMTHXLaw6D/pkS2sLKlwouKgh6poe0VlJRfcOVNl3Kg2HtCzK4ph26MvBX9DlqS7LO7rwzQce9NHEzhaD62MmpjTTNullw1+ylDc0W9/IzqW5fe8un3McejXLshkuYEhyDYqosTE2MlIMmQzkJskkFzCplaUwQmQslRdUxKZXUhZgsKLMZD1IrRZLFjTE0TJjrkUWOuSsi0W8HO011sbFzBoys0/E3DpaN/Fo5WuXyTDcFyviqzjolqZyxtdXvSbXg0aJZYx7MsccpdGxcRgrjsovt05ryuT0/aGlJ21v4pohHUY5cWSlgmldGumWIPMinh5qdmjUpwSRbZCKKaw7C8My6gMLJbUZ1Sg0VpGvNXRn1sNLcVkZR9FWTImx09NGVqlSzGVM3cFSvqzRSIqEbIluNKjQEI3MIkIcK4BrAB+YGYbcKYAFM5XjlHI5Lk5Zl5nUznlTZy3HKrk3fl9DNqa2GnTXvMSnuX38fVP6FBMt1JWafQ58ejoy7EBsU97DGyDJIE5EEpD5shkVSZbEjmVKuKVOSzaRbSv3N7XLjRn8UoqUGn3ECZrRYmzK4BjXUg4S/mU3llfdr9L9PmmajJEeh8WSxZAmSQYhMsJhuRpjkySZEkgzqaVOz1OVizr6UrpPvSfyOjovJz9augvDRfIZPCIm6Ec6kuRtaRiRn4jhkXyKVTg8O41XUmNd2VOEH4JbpeypQjk0NKlVuit7kfDTQTdBFFlzHRkQXJIME+RtD2Nk1YbJkdR6EmxUZGNl23Yo1Gr7lnOnUkjC4nwzEyqN06lovk1cTnSKY4t7Z6GhyQ1DkXkxyQQIIAEawhGIag2CIAIMZ8PmcrxGeeVaKXbpuEmufu5RtdeF0/Q6jHz0S5sy8RXjTV3lc7Wb09LmfMk1TL8LcXaOQlOxbcrxXQHEsK6ydSjbNZySS0bW68GU+HYpVaUZL/H3HLpxdHVTUlaNGTukRMNOWgJBIERyGSQ9iKmTRHYrYqOhcaKmKehFokmc9havucVF/pn/Dl1fw/P6nVnn/tTilSWbMlJPNHqtUd1haueEZbZoqVuquS2vbYSfJKiSLIGOjIiMspj4srxZLFghE8TqcBPNSi/BL00+xySZ0HAqt4OPNP5P/u5u0cqlRh1kfjZpTi7aMpOpKCbky9exyH/AJBx1Wjh5Sg7LRSa3Sb3R0WzBF+DYw/GKc55FJX5mkmeCcO466VaPu5Nyvq7tt9T3DhVRypxb3aTIp80Sml4LhBm1J5vQzo1G5MryvoIIu5iWm9Cm5Fmk9CMXyOS4JJMiqMeyGqybIoqPDq9+Y2TJHMrVG7g1Yo8G/GQ9MQi9EByY64BDAIhCGAgtgEAjNxdbO+z0T+5SdKCdmr97eurEIzPl2y9ccIkpUIJdiKXSy1MfiHCXrOnFKb7UlH4ZPv8JfUIhTxxkqZLHklGVoxIV7Oz0ezT0aZYcxCOVfg6zXkbnFnQhEWA2UzP4hiEkxCF2SRfweEjh6EKjoqdScVUqtpOfaV1FX5JO1vyNo1lO8knZt6NWa6oIjXmVJIy4XbbYJATCIxM1okgyWLEIBMemafBK2WpblJW891/niIRfhbU0U5knBnQ3KnF+H061Nwmk4tWaYBHZfRx0cTw32FwtGv7xQejuk22l5HcUWoqyQBFa4Jy5HTcpaJDqGFtuIRJRT5IXROqKD7oQiW1CsZOLK9WnJiERcUNMi9wwOmIQUOz/9k=" alt="Back Wax">
  <div class="service-content">
    <h3>Back Wax</h3>
    <p>Professional back waxing for smooth skin.</p>
    <div class="price">₹1200</div>

    <form action="addCart.php" method="POST">
      <input type="hidden" name="product_name" value="Back Wax">
      <input type="hidden" name="price" value="1200">
      <input type="hidden" name="quantity" value="1">
      <button class="book-btn">Add to Cart 🛒</button>
    </form>
  </div>
</div>

</section>

<footer>
  © 2025 Glow Byte | All Rights Reserved
</footer>

</body>
</html>
