<!DOCTYPE html>
<html>
<head>
    <title>Login & Register BikePath</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center h-screen">

<div class="bg-white p-6 rounded-2xl shadow-md w-80">

    <!-- LOGIN -->
    <h3 class="font-semibold mt-2 mb-2">Sign In</h3>
    <form action="login.php" method="post" class="flex flex-col gap-2">
        
        <label class="text-sm">Email</label>
        <input 
            type="email" 
            name="email" 
            placeholder="@gmail.com"
            class="border rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-black"
            required
        >

        <label class="text-sm">Password</label>
        <input 
            type="password" 
            name="password" 
            placeholder="Password"
            class="border rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-black"
            required
        >

        <button 
            type="submit" 
            name="signin"
            class="bg-black text-white p-2 rounded-xl mt-2 hover:bg-gray-800"
        >
            Sign In
        </button>
    </form>

    <hr class="my-4">

    <!-- REGISTER -->
    <h3 class="font-semibold mb-2">Sign Up</h3>
    <form action="register.php" method="post" class="flex flex-col gap-2">

        <label class="text-sm">Username</label>
        <input 
            type="text" 
            name="username" 
            placeholder="Username"
            class="border rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-black"
            required
        >

        <label class="text-sm">Email</label>
        <input 
            type="email" 
            name="email" 
            placeholder="@gmail.com"
            class="border rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-black"
            required
        >

        <label class="text-sm">Password</label>
        <input 
            type="password" 
            name="password" 
            placeholder="Password"
            class="border rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-black"
            required
        >

        <button 
            type="submit" 
            name="signup"
            class="bg-black text-white p-2 rounded-xl mt-2 hover:bg-gray-800"
        >
            Sign Up
        </button>
    </form>

</div>
</body>
</html>