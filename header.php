<?php
// Include db.php first to connect to database and start session
// db.php contains session_start(), so it must be called before any HTML output
include 'db.php'; 
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asset Tracker</title>
    <!-- Google Fonts: Kanit -->
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js for interactive components -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#8f4696',
                        'primary-dark': '#7a3b80',
                        'primary-light': '#a855f7',
                    },
                    fontFamily: {
                        sans: ['Kanit', 'sans-serif'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.5s ease-out',
                        'bounce-subtle': 'bounceSubtle 2s infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(20px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        bounceSubtle: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-5px)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* Custom gradient backgrounds */
        .gradient-primary {
            background: linear-gradient(135deg, #8f4696 0%, #a855f7 100%);
        }
        .gradient-dark {
            background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
        }
        .gradient-light {
            background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
        }
        /* Glass morphism effect */
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        /* Hover lift effect */
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        /* Dark mode transitions */
        * {
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }
        
        /* Dark mode toggle switch */
        .theme-toggle {
            position: relative;
            width: 60px;
            height: 30px;
            background: linear-gradient(135deg, #8f4696 0%, #a855f7 100%);
            border-radius: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .dark .theme-toggle {
            background: linear-gradient(135deg, #1f2937 0%, #374151 100%);
        }
        .theme-toggle-slider {
            position: absolute;
            top: 3px;
            left: 3px;
            width: 24px;
            height: 24px;
            background: white;
            border-radius: 50%;
            transition: transform 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        .dark .theme-toggle-slider {
            transform: translateX(30px);
        }
    </style>
</head>
<body class="font-sans bg-gradient-to-br from-gray-50 via-purple-50 to-pink-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 min-h-screen">

<nav class="bg-white dark:bg-gray-800 shadow-lg border-b border-purple-100 dark:border-gray-700 transition-colors">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between">
            <a href="dashboard.php" class="flex items-center py-4 group">
                <img src="download-removebg-preview.png" height="35" class="h-10 mr-3 transition-transform group-hover:scale-110">
                <span class="bg-gradient-to-r from-primary to-primary-light bg-clip-text text-transparent font-bold text-xl">
                    ระบบติดตามครุภัณฑ์ แผนกวิชาการโรงแรม
                </span>
            </a>
            
            <!-- Mobile menu button -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden text-gray-600 dark:text-gray-300 hover:text-primary focus:outline-none transition-colors" x-data="{ mobileMenuOpen: false }">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>

            <!-- Desktop menu -->
            <?php if (isset($_SESSION['user_id'])): ?>
            <div class="hidden lg:flex items-center space-x-8" x-data="{ userDropdownOpen: false }">
                <a href="dashboard.php" class="text-gray-700 dark:text-gray-300 hover:text-primary dark:hover:text-primary-light font-medium transition-all duration-200 relative group">
                    หน้าหลัก
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-gradient-to-r from-primary to-primary-light group-hover:w-full transition-all duration-300"></span>
                </a>
                <a href="manage_assets.php" class="text-gray-700 dark:text-gray-300 hover:text-primary dark:hover:text-primary-light font-medium transition-all duration-200 relative group">
                    ข้อมูลครุภัณฑ์
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-gradient-to-r from-primary to-primary-light group-hover:w-full transition-all duration-300"></span>
                </a>
                <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="admin_users.php" class="text-gray-700 dark:text-gray-300 hover:text-primary dark:hover:text-primary-light font-medium transition-all duration-200 relative group">
                    ข้อมูลผู้ใช้งาน
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-gradient-to-r from-primary to-primary-light group-hover:w-full transition-all duration-300"></span>
                </a>
                <a href="admin_chats.php" class="text-gray-700 dark:text-gray-300 hover:text-primary dark:hover:text-primary-light font-medium transition-all duration-200 relative group">
                    <i class="fas fa-comments"></i> ติดต่อแอดมิน
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-gradient-to-r from-primary to-primary-light group-hover:w-full transition-all duration-300"></span>
                </a>
                <?php else: ?>
                <a href="contact_admin.php" class="text-gray-700 dark:text-gray-300 hover:text-primary dark:hover:text-primary-light font-medium transition-all duration-200 relative group">
                    <i class="fas fa-comment-dots"></i> ติดต่อแอดมิน
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-gradient-to-r from-primary to-primary-light group-hover:w-full transition-all duration-300"></span>
                </a>
                <?php endif; ?>
                
                <!-- Dark Mode Toggle -->
                <div class="theme-toggle" onclick="toggleTheme()" title="สลับธีม">
                    <div class="theme-toggle-slider">
                        <i class="fas fa-sun text-yellow-500 text-xs dark:hidden"></i>
                        <i class="fas fa-moon text-purple-600 text-xs hidden dark:block"></i>
                    </div>
                </div>
                
                <!-- User Dropdown -->
                <div class="relative" @click.away="userDropdownOpen = false">
                    <button @click="userDropdownOpen = !userDropdownOpen" class="flex items-center space-x-2 px-4 py-2 rounded-full bg-gradient-to-r from-primary to-primary-light text-white font-medium hover:shadow-lg transition-all duration-200 focus:outline-none">
                        <i class="fas fa-user-circle"></i>
                        <span><?php echo isset($_SESSION['fullname']) ? $_SESSION['fullname'] : 'User'; ?></span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="userDropdownOpen" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute right-0 mt-3 w-56 bg-white dark:bg-gray-800 rounded-xl shadow-2xl py-2 z-50 border border-gray-100 dark:border-gray-700"
                         style="display: none;">
                        <a href="profile.php" class="flex items-center px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-gradient-to-r hover:from-purple-50 hover:to-pink-50 dark:hover:from-gray-700 dark:hover:to-gray-600 transition-colors">
                            <i class="fas fa-user-edit mr-3 text-primary"></i>
                            แก้ไขโปรไฟล์
                        </a>
                        <hr class="my-1 border-gray-100 dark:border-gray-700">
                        <a href="logout.php" class="flex items-center px-4 py-3 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                            <i class="fas fa-sign-out-alt mr-3"></i>
                            ออกจากระบบ
                        </a>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="hidden lg:flex items-center space-x-4">
                <!-- Dark Mode Toggle for guests -->
                <div class="theme-toggle" onclick="toggleTheme()" title="สลับธีม">
                    <div class="theme-toggle-slider">
                        <i class="fas fa-sun text-yellow-500 text-xs dark:hidden"></i>
                        <i class="fas fa-moon text-purple-600 text-xs hidden dark:block"></i>
                    </div>
                </div>
                <a href="login.php" class="px-6 py-2 rounded-full bg-gradient-to-r from-primary to-primary-light text-white font-medium hover:shadow-lg transition-all duration-200">
                    เข้าสู่ระบบ
                </a>
            </div>
            <?php endif; ?>
        </div>

        <!-- Mobile menu -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-1"
             class="lg:hidden pb-4 border-t border-gray-100 dark:border-gray-700 mt-2"
             style="display: none;"
             x-data="{ mobileMenuOpen: false }">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="block py-3 px-4 text-gray-700 dark:text-gray-300 hover:bg-gradient-to-r hover:from-purple-50 hover:to-pink-50 dark:hover:from-gray-700 dark:hover:to-gray-600 hover:text-primary rounded-lg mx-2 my-1 transition-colors">หน้าหลัก</a>
                <a href="manage_assets.php" class="block py-3 px-4 text-gray-700 dark:text-gray-300 hover:bg-gradient-to-r hover:from-purple-50 hover:to-pink-50 dark:hover:from-gray-700 dark:hover:to-gray-600 hover:text-primary rounded-lg mx-2 my-1 transition-colors">ข้อมูลครุภัณฑ์</a>
                <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="admin_users.php" class="block py-3 px-4 text-gray-700 dark:text-gray-300 hover:bg-gradient-to-r hover:from-purple-50 hover:to-pink-50 dark:hover:from-gray-700 dark:hover:to-gray-600 hover:text-primary rounded-lg mx-2 my-1 transition-colors">ข้อมูลผู้ใช้งาน</a>
                <a href="admin_chats.php" class="block py-3 px-4 text-gray-700 dark:text-gray-300 hover:bg-gradient-to-r hover:from-purple-50 hover:to-pink-50 dark:hover:from-gray-700 dark:hover:to-gray-600 hover:text-primary rounded-lg mx-2 my-1 transition-colors">
                    <i class="fas fa-comments"></i> ติดต่อแอดมิน
                </a>
                <?php else: ?>
                <a href="contact_admin.php" class="block py-3 px-4 text-gray-700 dark:text-gray-300 hover:bg-gradient-to-r hover:from-purple-50 hover:to-pink-50 dark:hover:from-gray-700 dark:hover:to-gray-600 hover:text-primary rounded-lg mx-2 my-1 transition-colors">
                    <i class="fas fa-comment-dots"></i> ติดต่อแอดมิน
                </a>
                <?php endif; ?>
                <!-- Dark Mode Toggle Mobile -->
                <div class="flex items-center justify-between py-3 px-4 mx-2 my-1">
                    <span class="text-gray-700 dark:text-gray-300 font-medium">โหมดมืด</span>
                    <div class="theme-toggle" onclick="toggleTheme()">
                        <div class="theme-toggle-slider">
                            <i class="fas fa-sun text-yellow-500 text-xs dark:hidden"></i>
                            <i class="fas fa-moon text-purple-600 text-xs hidden dark:block"></i>
                        </div>
                    </div>
                </div>
                <a href="profile.php" class="block py-3 px-4 text-gray-700 dark:text-gray-300 hover:bg-gradient-to-r hover:from-purple-50 hover:to-pink-50 dark:hover:from-gray-700 dark:hover:to-gray-600 hover:text-primary rounded-lg mx-2 my-1 transition-colors">แก้ไขโปรไฟล์</a>
                <a href="logout.php" class="block py-3 px-4 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg mx-2 my-1 transition-colors">ออกจากระบบ</a>
            <?php else: ?>
                <!-- Dark Mode Toggle Mobile for guests -->
                <div class="flex items-center justify-between py-3 px-4 mx-2 my-1">
                    <span class="text-gray-700 dark:text-gray-300 font-medium">โหมดมืด</span>
                    <div class="theme-toggle" onclick="toggleTheme()">
                        <div class="theme-toggle-slider">
                            <i class="fas fa-sun text-yellow-500 text-xs dark:hidden"></i>
                            <i class="fas fa-moon text-purple-600 text-xs hidden dark:block"></i>
                        </div>
                    </div>
                </div>
                <a href="login.php" class="block py-3 px-4 text-center bg-gradient-to-r from-primary to-primary-light text-white rounded-lg mx-2 my-1 font-medium">เข้าสู่ระบบ</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container mx-auto px-4 py-8">

<script>
// Dark mode toggle function
function toggleTheme() {
    const html = document.documentElement;
    const isDark = html.classList.contains('dark');
    
    if (isDark) {
        html.classList.remove('dark');
        localStorage.setItem('theme', 'light');
    } else {
        html.classList.add('dark');
        localStorage.setItem('theme', 'dark');
    }
}

// Initialize theme on page load
(function() {
    const savedTheme = localStorage.getItem('theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    
    if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
        document.documentElement.classList.add('dark');
    }
})();
</script>
