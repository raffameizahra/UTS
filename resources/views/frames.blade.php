<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTS Pemrograman Web - Raffa Meizahra</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f7f7f7;
        }

        .frame {
            border: 2px solid #bfbfbf; /* garis antar kotak */
            padding: 12px;
            font-weight: 600;
            border-radius: 6px;
            text-align: left;
            background-color: white;
            height: 200px; /* tinggi seragam */
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* Warna frame sesuai sebelumnya */
        .first-frame {
            background-color: #ff8c42;
            color: black;
        }
        .second-frame, .third-frame {
            background-color: #ffe5d4;
        }
        .fourth-frame, .fifth-frame, .sixth-frame {
            background-color: #fff2ea;
        }

        /* Jarak antar kotak sangat kecil */
        .row.g-0 {
            --bs-gutter-x: 0.25rem;
            --bs-gutter-y: 0.25rem;
        }

        /* Animasi blink */
        .blink {
            animation: blinker 1s linear infinite;
        }
        @keyframes blinker {
            50% { opacity: 0; }
        }

        /* Marquee hitam */
        marquee {
            font-weight: bold;
            color: black;
        }

        /* List */
        ul {
            list-style-type: disc;
            padding-left: 20px;
            margin: 0;
        }

        /* Ukuran gambar */
        .small-img {
            width: 90px;
            height: auto;
        }

        /* Responsif di HP */
        @media (max-width: 768px) {
            .frame {
                height: auto;
            }
        }
    </style>
</head>
<body class="p-2">

<div class="container">

    <!-- FRAME 1 -->
    <div class="row g-0 mb-1">
        <div class="col-12">
            <div class="frame first-frame">
                <h5>First Frame: Name and Address</h5>
                <p>Raffa Meizahra<br>Jl. Mawar No. 123, Jakarta</p>
            </div>
        </div>
    </div>

    <!-- FRAME 2 & 3 sejajar -->
    <div class="row g-0 mb-1">
        <div class="col-md-6 col-sm-12">
            <div class="frame second-frame">
                <h5>Second Frame</h5>
                <p>Bulleted list of qualifications:</p>
                <ul>
                    <li>HTML, CSS, JavaScript</li>
                    <li>Laravel Framework</li>
                    <li>Database Management</li>
                </ul>
            </div>
        </div>

        <div class="col-md-6 col-sm-12">
            <div class="frame third-frame">
                <h5>Third Frame</h5>
                <p>Links to favourite sites:</p>
                <a href="https://www.google.com" target="_blank">Google</a><br>
                <a href="https://github.com" target="_blank">GitHub</a><br>
                <a href="https://www.youtube.com" target="_blank">YouTube</a>
            </div>
        </div>
    </div>

    <!-- FRAME 4, 5, 6 sejajar -->
    <div class="row g-0">
        <div class="col-md-4 col-sm-12">
            <div class="frame fourth-frame">
                <h5>Fourth Frame</h5>
                <marquee behavior="scroll" direction="left">
                    Scrolling message: Selamat Datang di UTS Pemrograman Web!
                </marquee>
            </div>
        </div>

        <div class="col-md-4 col-sm-12">
            <div class="frame fifth-frame">
                <h5>Fifth Frame</h5>
                <p class="blink">Blinking reminder: Jangan lupa submit tugas!</p>
            </div>
        </div>

        <div class="col-md-4 col-sm-12">
            <div class="frame sixth-frame">
                <h5>Sixth Frame</h5>
                <img src="https://2.bp.blogspot.com/-g1xsF4-Uz-o/UdDve-JmsVI/AAAAAAAACV8/zmtFNXRfxbQ/s1600/download+gambar+buah+jeruk.jpg"
                     class="img-fluid rounded shadow small-img" alt="Example Image">
            </div>
        </div>
    </div>
    <div style="text-align: right; margin-top: 15px;">
      <button id="nextBtn" class="next-btn">Prev </button>
    </div>
</div>

</body>

<script>
            nextBtn.addEventListener("click", () => {
          window.location.href = "/quizessay"; // Ganti dengan halaman tujuan kamu
        });
</script>
</html>
