<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Note It! - Modern Note Taking</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
      @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
      }
      @keyframes pulse-glow {
        0%, 100% { box-shadow: 0 0 20px rgba(59, 130, 246, 0.5); }
        50% { box-shadow: 0 0 40px rgba(59, 130, 246, 0.8); }
      }
      .float-animation { animation: float 3s ease-in-out infinite; }
      .pulse-glow { animation: pulse-glow 2s ease-in-out infinite; }
    </style>
  </head>
  <body class="bg-gradient-to-br from-gray-900 via-purple-900 to-blue-900 min-h-screen text-white overflow-x-hidden">
    <!-- Header -->
    <header class="relative z-10">
      <div class="container mx-auto px-6 py-6">
        <div class="flex items-center justify-between">
          <!-- Logo -->
          <div class="flex items-center space-x-2">
            <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
              </svg>
            </div>
            <h1 class="text-2xl font-bold">
              Note <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-400">It!</span>
            </h1>
          </div>

          <!-- Navigation -->
          <nav class="hidden md:block">
            <ul class="flex space-x-8">
              <li><a href="index.php" class="hover:text-blue-400 transition-colors duration-300 font-medium border-b-2 border-blue-500">HOME</a></li>
              <li><a href="signup.php" class="hover:text-blue-400 transition-colors duration-300 font-medium">SIGN UP</a></li>
              <li><a href="signin.php" class="hover:text-blue-400 transition-colors duration-300 font-medium">SIGN IN</a></li>
            </ul>
          </nav>

          <!-- Mobile Menu Button -->
          <button class="md:hidden p-2">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
          </button>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-6 py-12">
      <div class="flex flex-col lg:flex-row items-center justify-between min-h-[70vh]">
        
        <!-- Text Content -->
        <div class="lg:w-1/2 lg:pr-12 mb-12 lg:mb-0">
          <div class="space-y-6">
            <!-- Main Heading -->
            <div class="space-y-4">
              <h1 class="text-5xl lg:text-7xl font-bold leading-tight">
                Note 
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 via-purple-400 to-pink-400 animate-pulse">
                  It!
                </span>
              </h1>
              <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full"></div>
            </div>

            <!-- Description -->
            <p class="text-xl text-gray-300 leading-relaxed max-w-lg">
              Meet <strong class="text-blue-400">Note It!</strong>, the modernized app that makes note-taking a breeze. 
              Jot down ideas effortlessly, organize them with ease, and retrieve information lightning-fast. 
              Its customized formatting options and ideal sharing capabilities make Note It! an indispensable 
              tool for maximizing your efficiency.
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4 pt-6">
              <a href="signup.php" 
                 class="inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 rounded-xl font-semibold text-lg transition-all duration-300 transform hover:scale-105 pulse-glow">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
                GET STARTED
              </a>
              
              <a href="signin.php" 
                 class="inline-flex items-center justify-center px-8 py-4 border-2 border-blue-500 hover:bg-blue-500 rounded-xl font-semibold text-lg transition-all duration-300">
                SIGN IN
              </a>
            </div>

            <!-- Feature Pills -->
            <div class="flex flex-wrap gap-3 pt-6">
              <span class="px-4 py-2 bg-white/10 rounded-full text-sm backdrop-blur-sm">⚡ Lightning Fast</span>
              <span class="px-4 py-2 bg-white/10 rounded-full text-sm backdrop-blur-sm">🎨 Customizable</span>
              <span class="px-4 py-2 bg-white/10 rounded-full text-sm backdrop-blur-sm">📱 Cross Platform</span>
            </div>
          </div>
        </div>

        <!-- Image/Icon Section -->
        <div class="lg:w-1/2 flex justify-center">
          <div class="relative">
            <!-- Main Icon Container -->
            <div class="relative w-80 h-80 float-animation">
              <!-- Background Glow -->
              <div class="absolute inset-0 bg-gradient-to-r from-blue-500/30 to-purple-500/30 rounded-full blur-3xl"></div>
              
              <!-- Main Circle -->
              <div class="relative w-full h-full bg-gradient-to-br from-gray-800/80 to-gray-900/80 rounded-full backdrop-blur-sm border border-white/20 flex items-center justify-center">
                <!-- Note Icon -->
                <div class="w-32 h-32 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-2xl">
                  <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                  </svg>
                </div>
              </div>
            </div>

            <!-- Floating Elements -->
            <div class="absolute -top-8 -left-8 w-16 h-16 bg-blue-500/20 rounded-full backdrop-blur-sm animate-bounce"></div>
            <div class="absolute -bottom-8 -right-8 w-12 h-12 bg-purple-500/20 rounded-full backdrop-blur-sm animate-bounce" style="animation-delay: 0.5s;"></div>
            <div class="absolute top-1/2 -right-16 w-8 h-8 bg-pink-500/20 rounded-full backdrop-blur-sm animate-bounce" style="animation-delay: 1s;"></div>
          </div>
        </div>
      </div>
    </main>

    <!-- Background Decorations -->
    <div class="fixed inset-0 -z-10">
      <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl"></div>
      <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl"></div>
    </div>
  </body>
</html>