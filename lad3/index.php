<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lập trình web 1 - PHP&amp;MySQL - Lab 3</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .lorem-box {
            background-color: #e9ecef;
            padding: 18px 20px;
            margin-bottom: 16px;
            border-radius: 4px;
        }
        .lorem-box h2 {
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .lorem-box p {
            font-size: 0.85rem;
            color: #495057;
            margin-bottom: 0;
        }
        .site-footer {
            background-color: #212529;
            color: #f8f9fa;
            font-size: 0.85rem;
        }
        .site-footer a {
            color: #adb5bd;
            text-decoration: none;
        }
        .site-footer a:hover {
            color: #ffffff;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-2">
        <div class="container">
            <a class="navbar-brand fw-semibold fs-6" href="#">Navbar scroll</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navDemo">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navDemo">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 small">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Liên kết 1</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Liên kết 2
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="#">Mục con 1</a></li>
                            <li><a class="dropdown-item" href="#">Mục con 2</a></li>
                        </ul>
                    </li>
                </ul>
                <form class="d-flex" role="search" onsubmit="return false;">
                    <input class="form-control form-control-sm me-2" type="search" placeholder="Nhập...">
                    <button class="btn btn-outline-success btn-sm" type="submit">Tìm</button>
                </form>
            </div>
        </div>
    </nav>
    
    <main class="container my-4">
        <div class="lorem-box">
            <h2>Lorem ipsum dolor sit amet.</h2>
            <p>
Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam id quasi voluptas saepe! Quasi repellat aliquid est dolorum quidem tenetur error ad similique, molestiae non, iste exercitationem suscipit ex minima molestiae corrupti eligendi quibusdam voluptatum facilis nobis et ducimus esse! Rerum sapiente ut asperiores laudantium, aut quis quam nisi accusamus explicabo vero numquam maxime, neque obcaecati, iusto incidunt eligendi ab voluptas eum. Consequuntur voluptate voluptatum totam pariatur nostrum asperiores deserunt consectetur ipsa iste delectus! Iusto, totam hic suscipit est earum magni quisquam blanditiis eveniet numquam eum laboriosam sed tempora unde ipsum delectus mollitia sequi dolorem explicabo. Harum in minima possimus!
            </p>
        </div>

        <div class="lorem-box">
            <h2>Lorem ipsum dolor sit amet.</h2>
            <p>
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam id quasi voluptas saepe! Quasi repellat aliquid est dolorum quidem tenetur error ad similique, molestiae non, iste exercitationem suscipit ex minima molestiae corrupti eligendi quibusdam voluptatum facilis nobis et ducimus esse! Rerum sapiente ut asperiores laudantium, aut quis quam nisi accusamus explicabo vero numquam maxime, neque obcaecati, iusto incidunt eligendi ab voluptas eum. Consequuntur voluptate voluptatum totam pariatur nostrum asperiores deserunt consectetur ipsa iste delectus! Iusto, totam hic suscipit est earum magni quisquam blanditiis eveniet numquam eum laboriosam sed tempora unde ipsum delectus mollitia sequi dolorem explicabo. Harum in minima possimus!
            </p>
        </div>

        <div class="lorem-box">
            <h2>Lorem ipsum dolor sit amet.</h2>
            <p>
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam id quasi voluptas saepe! Quasi repellat aliquid est dolorum quidem tenetur error ad similique, molestiae non, iste exercitationem suscipit ex minima molestiae corrupti eligendi quibusdam voluptatum facilis nobis et ducimus esse! Rerum sapiente ut asperiores laudantium, aut quis quam nisi accusamus explicabo vero numquam maxime, neque obcaecati, iusto incidunt eligendi ab voluptas eum. Consequuntur voluptate voluptatum totam pariatur nostrum asperiores deserunt consectetur ipsa iste delectus! Iusto, totam hic suscipit est earum magni quisquam blanditiis eveniet numquam eum laboriosam sed tempora unde ipsum delectus mollitia sequi dolorem explicabo. Harum in minima possimus!
            </p>
        </div>
    </main>

    <footer class="site-footer pt-4 pb-3 mt-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h6 class="fw-bold text-white">Website PHP</h6>
                    <p class="text-secondary mb-0">
                        Website thực hành môn PHP, sử dụng Bootstrap 5 và kỹ thuật nhúng file với include, require.
</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h6 class="fw-bold text-white">Liên kết</h6>
                    <ul class="list-unstyled mb-0">
                        <li><a href="#">Liên kết 1</a></li>
                        <li><a href="#">Liên kết 2</a></li>
                        <li><a href="#">Liên kết 3</a></li>
                        <li><a href="#">Liên kết 4</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h6 class="fw-bold text-white">Thông tin sinh viên</h6>
                    <p class="text-secondary mb-1">Họ tên: tran tuanvy</p>
                    <p class="text-secondary mb-1">MSSV: 21251100986</p>
                    <p class="text-secondary mb-0">email:trantuanvy13062006@gmail.com</p>
                </div>
            </div>
            <hr class="border-secondary my-2">
            <p class="text-center text-secondary small mb-0">&copy; 2026 Website PHP. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>