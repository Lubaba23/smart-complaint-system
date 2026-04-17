<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Complaint System</title>
    <script src="index.js"></script>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>

<nav class="bg-white shadow-md fixed w-full z-50">
    <div class="max-w-7xl mx-auto flex justify-between items-center p-4">

        <a href="#" class="text-xl font-bold-italic text-center text-blue-600">
            Smart Complaint System
        </a>

        <div class="hidden md:flex space-x-6 text-gray-700">
            <a href="index.php" class="text-xl font-bold text-center text-black-600 hover:text-blue-500">Home</a>
            <a href="#" class="text-xl font-bold text-center text-black-600 hover:text-blue-500">About</a>
            <a href="#" class="text-xl font-bold text-center text-black-600 hover:text-blue-500">Features</a>
            <a href="#" class="text-xl font-bold text-center text-black-600 hover:text-blue-500">Services</a>
            <a href="#" class="text-xl font-bold text-center text-black-600 hover:text-blue-500">Contact</a>
        </div>

    </div>
</nav>

<section class="min-h-screen flex items-center justify-center bg-cover bg-center relative"
    <div class="absolute inset-0">
         <img 
            src="https://media.giphy.com/media/3o7TKTDn976rzVgky4/giphy.gif"
            class="w-full h-full object-cover"
            alt="office customer support desk"
        >
    </div>
    <div class="absolute inset-0 bg-black/60"></div>

    <div class="relative text-center text-white px-6 max-w-2xl">

        <h1 class="text-3xl md:text-5xl font-bold mb-6">
            Welcome to the Smart Complaint System
        </h1>

        <p class="text-lg mb-8 text-gray-200">
            We are a team of dedicated professionals committed to providing the best service.
        </p>

        <div class="space-x-4">
           <button onclick="openComplaint()" class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-lg">
            Submit Complaint
            </button>

            <button class="bg-white text-black hover:bg-gray-200 px-6 py-3 rounded-lg">
                Track Status
            </button>
        </div>

    </div>
</section>
<!-- Complaint Modal -->
<div id="complaintModal" class="hidden fixed inset-0 bg-black/70 flex items-center justify-center">

    <div class="bg-white w-full max-w-md p-6 rounded-lg">

        <h2 class="text-xl font-bold mb-4">Select Complaint Type</h2>

        <select id="complaintType" onchange="showSolution()" class="w-full border p-2 mb-4">
            <option value="">-- Choose Issue --</option>
            <option value="electricity">Electricity Problem</option>
            <option value="water">Water Issue</option>
            <option value="internet">Internet Problem</option>
            <option value="road">Road Damage</option>
        </select>

        <div id="solutionBox" class="bg-gray-100 p-3 rounded mb-4 text-sm text-gray-700">
            Solution will appear here...
        </div>

        <button onclick="closeComplaint()" class="bg-red-500 text-white px-4 py-2 rounded">
            Close
        </button>

    </div>

</div>


</body>
</html>