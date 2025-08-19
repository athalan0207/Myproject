<?php
require_once 'function/copyright.php';

?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Donasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"></link>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-image:url('assets/img_about/DM.jpg');
            background-color: rgba(255, 255, 255, 0.6);
            background-blend-mode:lighten;
        }
        .fade-in {
            animation: fadeIn 1s ease-in-out;
        }
        .slide-in {
            animation: slideIn 1s ease-in-out;
        }
        .bounce-in {
            animation: bounceIn 1s ease-in-out;
        }
        
        .contact-item {
            margin-bottom: 25px;
            padding-bottom: 25px;
            border-bottom: 1px solid #eee;
        }
        
        .contact-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }
        
        h2 {
            font-size: 1.3rem;
            color: #3498db;
            margin-bottom: 10px;
        }
        
        p {
            margin: 0;
            font-size: 1.1rem;
        }

         .email {
            color: #e74c3c;
            font-weight: 500;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        @keyframes slideIn {
            from {
                transform: translateX(-100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        @keyframes bounceIn {
            0% {
                transform: scale(0.5);
                opacity: 0;
            }
            60% {
                transform: scale(1.2);
                opacity: 1;
            }
            100% {
                transform: scale(1);
            }
        }
        .dropdown:hover .dropdown-menu {
            display: block;
        }
    </style>
</head>
<body class="flex flex-col min-h-screen">
    <nav class="bg-black shadow-md">
        <div class="container mx-auto p-4 flex justify-between items-center">
            <a href="#" class="text-2xl font-bold text-gray-200 slide-in">Bagkah - Berbagi Berkah</a>
            <div class="hidden md:flex space-x-2">
                <a href="about.php" class="text-gray-200 hover:text-blue-600 slide-in px-4 py-2">
                    <i class="fas fa-info-circle mr-2"></i>About</a>
                <a href="index.php" class="text-gray-200 hover:text-blue-600 slide-in px-4 py-2">
                    <i class="fas fa-home mr-2"></i>Home</a>
                <a href="tambah_donasi.php" class="text-gray-200 hover:text-blue-600 slide-in px-4 py-2">
                    <i class="fas fa-donate mr-2"></i>Donate</a>
                <a href="login.php" class="bg-gradient-to-r bg-blue-600 text-white px-4 py-2 rounded-lg shadow-md hover:bg-indigo-600 transition duration-300 bounce-in">
                    <i class="fas fa-user mr-2"></i>Login</a>
            </div>
            <div class="md:hidden relative dropdown">
                <button id="menu-button" class="text-white focus:outline-none hover:text-blue-600">
                    <i class="fas fa-bars"></i>
                </button>
                <div id="mobile-menu" class="dropdown-menu hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-20">
                    <a href="about.php" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                        <i class="fas fa-info-circle mr-2"></i>About</a>
                    <a href="index.php" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                        <i class="fas fa-home mr-2"></i>Home</a>
                    <a href="tambah_donasi.php" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                        <i class="fas fa-donate mr-2"></i>Donate</a>
                    <a href="login.php" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                        <i class="fas fa-user mr-2"></i>Login</a>
                </div>
            </div>
        </div>
    </nav>

        <div class="container mx-auto p-4 flex-grow">
            <section id="home" class="py-16 md:py-19 bg-gradient-to-br from-primary-50 to-primary-100">
                <div class="bg-white shadow-lg rounded-lg p-6 mb-6 relative fade-in flex flex-col md:flex-row items-center justify-between">
                    <div class="md:w-1/2 mb-10 md:mb-0">    
                        <div class="relative z-10">
                            <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-4 bounce-in">Contact <span class="text-primary-600 dark:text-primary-400">Me!</span></h1>
                            <p class="text-lg text-gray-600 dark:text-black mb-8 fade-in">Hubungi kami untuk informasi selanjutnya.</p>
                            
                        </div>
                    </div>
        
                    <div class="md:w-1/2 flex justify-between">
                        <div class="contact-methods">
                            <div class="contact-item">
                                <h2><i class="fas fa-user mr-2"></i>Email</h2>
                                <p>For general inquiries: <span class="email">athalla.ext@gmail.com</span></p>
                            </div>
                            
                            <div class="contact-item">
                                <h2><i class="fas fa-phone mr-2"></i>Phone</h2>
                                <p>Direct line: +62-821-1202-4023</p>
                                <p>Available Monday to Friday, 9AM - 5PM EST</p>
                            </div>
                            
                            <div class="contact-item">
                                <h2><i class="fas fa-newspaper mr-2"></i>Social Media</h2>
                                <a href="https://linkedin.com/in/athallah-aldi-ananta" class="hover:text-blue-600" target="_blank">linkedin.com/in/athallah-aldi-ananta</a>
                                <p>
                                <a href="https://www.instagram.com/athalan_an/" class="hover:text-blue-600" target="_blank">https://www.instagram.com/athalan_an/</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    

    <footer class="bg-gray-100 text-white mt-6">
        <div class="container mx-auto p-4 flex flex-col md:flex-row justify-between items-center">
            <div class="flex items-center space-x-2">
            <p class="text-black">
            Powered By:</p>
             <img src="assets/img_about/ThinkPad2.png" alt="thinkpad" width="50">
             <img src="assets/img_about/lenovo.png" alt="lenovo" width="50">
                        </div>
                    <p class="text-black">
                &copy; <?= $copyright; ?>
                </p>
            <div class="flex space-x-4 mt-4 md:mt-0">
                <a href="notfound.html" class="text-black hover:text-blue-800"><i class="fab fa-facebook-f"></i></a>
                <a href="notfound.html" class="text-black hover:text-blue-400"><i class="fab fa-twitter"></i></a>
                <a href="https://www.instagram.com/athalan_an/"  target="_blank" class="text-black hover:text-pink-600"><i class="fab fa-instagram"></i></a>
                <a href="https://linkedin.com/in/athallah-aldi-ananta" target="_blank" class="text-black hover:text-red-600"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('menu-button').addEventListener('click', function() {
            var menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        document.addEventListener('DOMContentLoaded', function() {
        const databerhasil = "<?php echo $databerhasil; ?>";
        const redirectUrl = "<?php echo $redirectUrl; ?>";

        if (databerhasil === "success") {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Data berhasil disimpan.',
            }).then(() => {
                window.location.href = redirectUrl; // Redirect setelah SweetAlert
            });
        } else if (databerhasil === "error") {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Terjadi kesalahan saat menyimpan data.',
            });
        }
    });

    // Add fade-in effect to elements
    document.addEventListener('DOMContentLoaded', function() {
        const fadeInElements = document.querySelectorAll('.fade-in');
        fadeInElements.forEach(element => {
            element.classList.add('opacity-0');
            setTimeout(() => {
                element.classList.remove('opacity-0');
            }, 100);
        });
    });

        // Add scroll-to-top button
        const scrollToTopButton = document.createElement('button');
        scrollToTopButton.innerHTML = '<i class="fas fa-arrow-up"></i>';
        scrollToTopButton.classList.add('fixed', 'bottom-4', 'right-4', 'bg-blue-600', 'text-white', 'p-3', 'rounded-full', 'shadow-md', 'hover:bg-blue-700', 'transition', 'duration-300', 'hidden');
        document.body.appendChild(scrollToTopButton);

        scrollToTopButton.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        window.addEventListener('scroll', () => {
            if (window.scrollY > 200) {
                scrollToTopButton.classList.remove('hidden');
            } else {
                scrollToTopButton.classList.add('hidden');
            }
        });
    </script>
</body>
</html>