<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>About Developer</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;

    background: linear-gradient(-45deg, #de59ed, #8c3eda, #6dd5ed, #2193b0);
    background-size: 400% 400%;
    animation: gradient 10s ease infinite;
}

@keyframes gradient {
    0% { background-position: 0% }
    50% { background-position: 100% }
    100% { background-position: 0% }
}

/* CARD */
/* CONTAINER JADI FLEX (KIRI - KANAN) */
.container {
    display: flex;
    width: 800px;
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
}

/* KIRI */
.left {
    width: 35%;
    background: linear-gradient(135deg, #de59ed, #8c3eda);
    color: white;
    text-align: center;
    padding: 30px 20px;
}

.left h2 {
    margin-top: 15px;
}

/* KANAN */
.right {
    width: 65%;
    padding: 30px;
}

/* FOTO */
.profile-img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    border: 4px solid white;
    object-fit: cover;
}

/* TEXT */
.desc {
    margin-bottom: 20px;
    color: #050505;
}

/* INFO */
.info {
    text-align: left;
    margin-bottom: 20px;
}

.info p {
    margin: 5px 0;
}

/* BUTTON */
.btn {
    display: inline-block;
    padding: 10px 20px;
    background: #8c3eda;
    color: white;
    border-radius: 20px;
    text-decoration: none;
}

/* SOCIAL */
.social {
    margin-top: 15px;
}

/* FOTO */
.profile-img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;

    border: 4px solid white;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);

    margin-bottom: 15px;
    transition: 0.3s;
}

.profile-img:hover {
    transform: scale(1.05);
}

/* TEXT */
h1 {
    color: #000000;
    margin-bottom: 5px;
}

.role {
    color: #eee;
    margin-bottom: 15px;
}

.desc {
    font-size: 14px;
    color: #000000;
    margin-bottom: 20px;
    line-height: 1.6;
}

/* INFO */
.info {
    text-align: left;
    font-size: 15px;
    margin-bottom: 20px;
    color: #000000;
}

.info p {
    margin: 8px 0;
}

/* BUTTON */
.btn {
    display: inline-block;
    padding: 10px 20px;
    background: linear-gradient(135deg, #ff7eb3, #8e44ad);
    color: white;
    border-radius: 25px;
    text-decoration: none;
    transition: 0.3s;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}


</style>
</head>

<body>
  <div class="container">

    <div class="left">
        <img src="qiara.jpeg" class="profile-img">
        <h2>Qiara Cahaya Winarta</h2>
        <p class="role">Web Developer</p>
    </div>

    <div class="right">
        <p class="desc">
            Website ini dibuat untuk mempermudah pengelolaan data buku secara digital,
            dengan sistem yang modern, cepat, dan user-friendly.
        </p>

        <div class="info">
            <p><b>Nama:</b> Qiara Cahaya Winarta</p>
            <p><b>Kelas:</b> XII PPLG 2 / 28</p>
            <p><b>Sekolah:</b> SMK Negeri 1 Kebumen</p>
            <p><b>Skill:</b> HTML, CSS, PHP, MySQL</p>
            <p><b>Email:</b> qiara@email.com</p>
            <p><b>Tanggal:</b> 19 April 2026</p>
        </div>

        <a href="index.php" class="btn">⬅ Back to Home</a>
    
</body>
</html>