<?php
session_start();
include_once 'dbconnect.php';  

// Check if the user is logged in
if (isset($_SESSION['user_id'])) {
    // Get the logged-in user's ID from the session
    $user_id = $_SESSION['user_id'];

    try {
        // Prepare the SQL query to fetch first and last name
        $query = "SELECT firstname, lastname FROM users WHERE id = :user_id";
        
        // Prepare statement with PDO
        $stmt = $pdo->prepare($query);
        
        // Bind the user_id parameter to the query
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        
        // Execute the statement
        $stmt->execute();
        
        // Fetch the data
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            // Successfully retrieved the user's details
            $_SESSION['firstname'] = htmlspecialchars($user['firstname']);
            $_SESSION['lastname'] = htmlspecialchars($user['lastname']);
        } else {
            // Handle the case when the user is not found (shouldn't happen if the session is valid)
            $_SESSION['firstname'] = 'Guest';
            $_SESSION['lastname'] = '';
        }
    } catch (PDOException $e) {
        // Handle any errors with the database query
        echo "<p>Error retrieving user details: " . $e->getMessage() . "</p>";
        $_SESSION['firstname'] = 'Guest';
        $_SESSION['lastname'] = '';
    }
} else {
    // If the user is not logged in
    $_SESSION['firstname'] = 'Guest';
    $_SESSION['lastname'] = '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard - Note It!</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        .slide-in { animation: slideIn 0.6s ease-out; }
        .fade-in { animation: fadeIn 0.6s ease-out; }
        .pulse-animation { animation: pulse 2s infinite; }
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .note-card-hover {
            transition: all 0.3s ease;
        }
        .note-card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-900 via-purple-900 to-blue-900 min-h-screen text-white">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-80 bg-black/30 backdrop-blur-xl border-r border-white/10 slide-in">
            <!-- Logo -->
            <div class="p-6 border-b border-white/10">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold">
                        Note <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-400">It!</span>
                    </h1>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="p-6 space-y-2">
                <a href="#" class="flex items-center space-x-3 px-4 py-3 bg-blue-500/20 rounded-xl border border-blue-500/30 text-blue-300 font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>All Notes</span>
                    <div class="ml-auto bg-blue-500/30 text-blue-300 text-xs px-2 py-1 rounded-full">12</div>
                </a>

                <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all duration-300 text-gray-300 hover:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                    <span>Favorites</span>
                    <div class="ml-auto bg-red-500/30 text-red-300 text-xs px-2 py-1 rounded-full">3</div>
                </a>

                <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all duration-300 text-gray-300 hover:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                    </svg>
                    <span>Archives</span>
                    <div class="ml-auto bg-gray-500/30 text-gray-300 text-xs px-2 py-1 rounded-full">7</div>
                </a>

                <div class="border-t border-white/10 my-6"></div>

                <a href="signin.php" onclick="confirmLogout(event)" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-red-500/20 transition-all duration-300 text-gray-300 hover:text-red-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span>Logout</span>
                </a>
            </nav>

            <!-- User Profile -->
            <div class="absolute bottom-0 left-0 right-0 p-6 border-t border-white/10">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center space-x-2">
                            <div class="w-2 h-2 bg-green-400 rounded-full pulse-animation"></div>
                            <span class="text-xs text-gray-400">Online</span>
                        </div>
                        <?php
                        if ($_SESSION['firstname'] && $_SESSION['lastname']) {
                            echo "<p class='text-white font-medium truncate'>Hi " . htmlspecialchars($_SESSION['firstname']) . " " . htmlspecialchars($_SESSION['lastname']) . "!</p>";
                            echo "<p class='text-gray-400 text-sm'>Welcome back</p>";
                        } else {
                            echo "<p class='text-white font-medium'>Hi Guest!</p>";
                            echo "<p class='text-gray-400 text-sm'>Please log in</p>";
                        }
                        ?>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-hidden">
            <!-- Header -->
            <header class="bg-white/5 backdrop-blur-sm border-b border-white/10 px-8 py-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <h2 class="text-3xl font-bold">All Notes</h2>
                        <div class="text-gray-400">
                            <span class="text-blue-400 font-semibold">12</span> notes total
                        </div>
                    </div>

                    <div class="flex items-center space-x-4">
                        <!-- Search -->
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <input 
                                type="text" 
                                placeholder="Search notes..." 
                                class="w-80 pl-12 pr-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                            />
                        </div>

                        <!-- Add Note Button -->
                        <button class="flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            <span>Add Note</span>
                        </button>
                    </div>
                </div>
            </header>

            <!-- Notes Grid -->
            <div class="p-8 overflow-y-auto h-full">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 fade-in">
                    
                    <!-- Note Card 1 -->
                    <div class="glass-effect rounded-2xl p-6 note-card-hover">
                        <div class="flex items-start justify-between mb-4">
                            <h3 class="text-xl font-semibold text-white truncate flex-1 mr-3">Meeting Notes</h3>
                            <div class="relative">
                                <button class="text-gray-400 hover:text-white p-1 rounded">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <p class="text-gray-300 mb-6 line-clamp-4">
                            Important discussion points from today's team meeting. Need to follow up on project deadlines and resource allocation.
                        </p>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 bg-yellow-400 rounded-full"></div>
                                <span class="text-gray-400 text-sm">Work</span>
                            </div>
                            <div class="flex items-center space-x-2 text-gray-400 text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <span>March 03, 2024</span>
                            </div>
                        </div>
                    </div>

                    <!-- Note Card 2 -->
                    <div class="glass-effect rounded-2xl p-6 note-card-hover">
                        <div class="flex items-start justify-between mb-4">
                            <h3 class="text-xl font-semibold text-white truncate flex-1 mr-3">Shopping List</h3>
                            <div class="relative">
                                <button class="text-gray-400 hover:text-white p-1 rounded">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <p class="text-gray-300 mb-6 line-clamp-4">
                            Grocery items for the week:
                            - Milk and bread
                            - Fresh vegetables 
                            - Chicken and rice
                            - Cleaning supplies
                        </p>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                                <span class="text-gray-400 text-sm">Personal</span>
                            </div>
                            <div class="flex items-center space-x-2 text-gray-400 text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <span>March 02, 2024</span>
                            </div>
                        </div>
                    </div>

                    <!-- Note Card 3 -->
                    <div class="glass-effect rounded-2xl p-6 note-card-hover">
                        <div class="flex items-start justify-between mb-4">
                            <h3 class="text-xl font-semibold text-white truncate flex-1 mr-3">Project Ideas</h3>
                            <div class="relative">
                                <button class="text-gray-400 hover:text-white p-1 rounded">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <p class="text-gray-300 mb-6 line-clamp-4">
                            Brainstorming session results. New app concepts and potential improvements for existing features. Great ideas to explore further.
                        </p>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 bg-purple-400 rounded-full"></div>
                                <span class="text-gray-400 text-sm">Creative</span>
                            </div>
                            <div class="flex items-center space-x-2 text-gray-400 text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <span>March 01, 2024</span>
                            </div>
                        </div>
                    </div>

                    <!-- Empty State / Add New Note -->
                    <div class="glass-effect rounded-2xl p-6 border-2 border-dashed border-white/30 hover:border-blue-400 transition-all duration-300 cursor-pointer group">
                        <div class="flex flex-col items-center justify-center h-full min-h-[200px] text-center">
                            <div class="w-16 h-16 bg-blue-500/20 rounded-2xl flex items-center justify-center mb-4 group-hover:bg-blue-500/30 transition-all duration-300">
                                <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-300 mb-2">Create New Note</h3>
                            <p class="text-gray-400 text-sm">Click here to add a new note</p>
                        </div>
                    </div>

                </div>
            </div>
        </main>
    </div>

    <script>
        function confirmLogout(event) {
            event.preventDefault();
            if (confirm("Are you sure you want to logout?")) {
                window.location.href = event.target.href;
            }
        }

        // Add some interactivity
        document.addEventListener('DOMContentLoaded', function() {
            // Animate note cards on load
            const noteCards = document.querySelectorAll('.note-card-hover');
            noteCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('fade-in');
            });
        });
    </script>
</body>
</html>