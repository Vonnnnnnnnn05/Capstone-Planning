<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LibMuseTrack-Q</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1E3A2F',
                        secondary: '#D4A373',
                        accent: '#F5F1E8'
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-accent text-gray-800">

<!-- Navbar -->
<header class="bg-white shadow-sm fixed w-full z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <div class="flex items-center gap-3">
            <div class="bg-primary text-white w-10 h-10 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-book-open-reader"></i>
            </div>
            <h1 class="text-xl font-bold text-primary">LibMuseTrack-Q</h1>
        </div>

        <nav class="hidden md:flex gap-8 text-sm font-medium">
            <a href="#features" class="hover:text-secondary">Features</a>
            <a href="#modules" class="hover:text-secondary">Modules</a>
            <a href="#workflow" class="hover:text-secondary">Workflow</a>
            <a href="#contact" class="hover:text-secondary">Contact</a>
        </nav>

        <a href="session/login.php" class="bg-primary text-white px-5 py-2 rounded-lg hover:bg-green-900 transition">
            Login
        </a>
    </div>
</header>

<!-- Hero Section -->
<section class="pt-32 pb-20">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

        <div>
            <span class="inline-block bg-secondary/20 text-primary px-4 py-2 rounded-full text-sm font-semibold mb-5">
                Library and Museum Management System
            </span>

            <h2 class="text-4xl md:text-6xl font-extrabold text-primary leading-tight mb-6">
                Smart Library and Museum Tracking with QR-Based Verification
            </h2>

            <p class="text-lg text-gray-600 mb-8">
                LibMuseTrack-Q is a web and kiosk-based system designed for Sultan Kudarat Provincial Library and Museum.
                It helps manage visitors, members, appointments, books, artifacts, borrowing, returns, fines, feedback, and reports.
            </p>

            <div class="flex flex-wrap gap-4">
                <a href="visitor/register.php" class="bg-primary text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-900 transition">
                    <i class="fa-solid fa-user-plus mr-2"></i>
                    Register Visitor
                </a>

                <a href="kiosk/index.php" class="border border-primary text-primary px-6 py-3 rounded-xl font-semibold hover:bg-primary hover:text-white transition">
                    <i class="fa-solid fa-qrcode mr-2"></i>
                    Open Kiosk
                </a>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-xl p-8">
            <div class="grid grid-cols-2 gap-5">
                <div class="bg-accent p-5 rounded-2xl">
                    <i class="fa-solid fa-calendar-check text-3xl text-primary mb-4"></i>
                    <h3 class="font-bold">Appointments</h3>
                    <p class="text-sm text-gray-600">Schedule and verify visits.</p>
                </div>

                <div class="bg-accent p-5 rounded-2xl">
                    <i class="fa-solid fa-book text-3xl text-primary mb-4"></i>
                    <h3 class="font-bold">Borrowing</h3>
                    <p class="text-sm text-gray-600">Track books and returns.</p>
                </div>

                <div class="bg-accent p-5 rounded-2xl">
                    <i class="fa-solid fa-landmark text-3xl text-primary mb-4"></i>
                    <h3 class="font-bold">Museum</h3>
                    <p class="text-sm text-gray-600">Manage artifacts and exhibits.</p>
                </div>

                <div class="bg-accent p-5 rounded-2xl">
                    <i class="fa-solid fa-chart-simple text-3xl text-primary mb-4"></i>
                    <h3 class="font-bold">Reports</h3>
                    <p class="text-sm text-gray-600">Generate printable records.</p>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Features -->
<section id="features" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-primary mb-4">Core System Features</h2>
        <p class="text-gray-600 mb-12">Designed for smooth library, museum, visitor, and kiosk operations.</p>

        <div class="grid md:grid-cols-3 gap-8 text-left">
            <div class="p-6 rounded-2xl border hover:shadow-lg transition">
                <i class="fa-solid fa-users text-3xl text-secondary mb-4"></i>
                <h3 class="font-bold text-xl mb-2">Visitor Registration</h3>
                <p class="text-gray-600">Register visitors through web or kiosk and store visit purpose records.</p>
            </div>

            <div class="p-6 rounded-2xl border hover:shadow-lg transition">
                <i class="fa-solid fa-id-card text-3xl text-secondary mb-4"></i>
                <h3 class="font-bold text-xl mb-2">Member Management</h3>
                <p class="text-gray-600">Manage borrower profiles, member codes, and printable member IDs.</p>
            </div>

            <div class="p-6 rounded-2xl border hover:shadow-lg transition">
                <i class="fa-solid fa-qrcode text-3xl text-secondary mb-4"></i>
                <h3 class="font-bold text-xl mb-2">QR/Code Verification</h3>
                <p class="text-gray-600">Verify appointments and member records using manual code or QR placeholder.</p>
            </div>

            <div class="p-6 rounded-2xl border hover:shadow-lg transition">
                <i class="fa-solid fa-book-bookmark text-3xl text-secondary mb-4"></i>
                <h3 class="font-bold text-xl mb-2">Book Borrowing</h3>
                <p class="text-gray-600">Approve borrow requests, assign due dates, and monitor book availability.</p>
            </div>

            <div class="p-6 rounded-2xl border hover:shadow-lg transition">
                <i class="fa-solid fa-money-bill-wave text-3xl text-secondary mb-4"></i>
                <h3 class="font-bold text-xl mb-2">Fines Tracking</h3>
                <p class="text-gray-600">Compute overdue fines and monitor payment status.</p>
            </div>

            <div class="p-6 rounded-2xl border hover:shadow-lg transition">
                <i class="fa-solid fa-file-lines text-3xl text-secondary mb-4"></i>
                <h3 class="font-bold text-xl mb-2">Reports</h3>
                <p class="text-gray-600">Generate reports for books, visitors, appointments, fines, and transactions.</p>
            </div>
        </div>
    </div>
</section>

<!-- Modules -->
<section id="modules" class="py-20 bg-accent">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-primary">System Modules</h2>
            <p class="text-gray-600 mt-3">Role-based modules for Admin, Staff, Members, Visitors, and Kiosk users.</p>
        </div>

        <div class="grid md:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm">
                <i class="fa-solid fa-user-shield text-primary text-2xl mb-3"></i>
                <h3 class="font-bold">Admin Panel</h3>
                <p class="text-sm text-gray-600">Users, roles, reports, dashboards, and full system control.</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm">
                <i class="fa-solid fa-book-open text-primary text-2xl mb-3"></i>
                <h3 class="font-bold">Library Module</h3>
                <p class="text-sm text-gray-600">Books, borrowers, borrowing, returns, and fines.</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm">
                <i class="fa-solid fa-building-columns text-primary text-2xl mb-3"></i>
                <h3 class="font-bold">Museum Module</h3>
                <p class="text-sm text-gray-600">Artifacts, exhibits, appointments, and visitor logbook.</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm">
                <i class="fa-solid fa-desktop text-primary text-2xl mb-3"></i>
                <h3 class="font-bold">Kiosk Module</h3>
                <p class="text-sm text-gray-600">Visitor registration, code verification, and check-in/out.</p>
            </div>
        </div>
    </div>
</section>

<!-- Workflow -->
<section id="workflow" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-primary">Simple System Workflow</h2>
            <p class="text-gray-600 mt-3">From registration to reporting.</p>
        </div>

        <div class="grid md:grid-cols-5 gap-5">
            <div class="text-center">
                <div class="mx-auto bg-primary text-white w-14 h-14 rounded-full flex items-center justify-center mb-4">1</div>
                <h3 class="font-bold">Register</h3>
                <p class="text-sm text-gray-600">Visitor or member creates a record.</p>
            </div>

            <div class="text-center">
                <div class="mx-auto bg-primary text-white w-14 h-14 rounded-full flex items-center justify-center mb-4">2</div>
                <h3 class="font-bold">Schedule</h3>
                <p class="text-sm text-gray-600">Visitor books an appointment.</p>
            </div>

            <div class="text-center">
                <div class="mx-auto bg-primary text-white w-14 h-14 rounded-full flex items-center justify-center mb-4">3</div>
                <h3 class="font-bold">Verify</h3>
                <p class="text-sm text-gray-600">Staff verifies code or QR.</p>
            </div>

            <div class="text-center">
                <div class="mx-auto bg-primary text-white w-14 h-14 rounded-full flex items-center justify-center mb-4">4</div>
                <h3 class="font-bold">Process</h3>
                <p class="text-sm text-gray-600">Borrow, return, check-in, or check-out.</p>
            </div>

            <div class="text-center">
                <div class="mx-auto bg-primary text-white w-14 h-14 rounded-full flex items-center justify-center mb-4">5</div>
                <h3 class="font-bold">Report</h3>
                <p class="text-sm text-gray-600">Generate dashboards and printable reports.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section id="contact" class="py-20 bg-primary text-white">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">
            Modernize Library and Museum Operations
        </h2>
        <p class="text-green-100 mb-8">
            LibMuseTrack-Q provides a simple, organized, and role-based management system for daily library and museum transactions.
        </p>

        <div class="flex justify-center flex-wrap gap-4">
            <a href="session/login.php" class="bg-secondary text-primary px-6 py-3 rounded-xl font-bold hover:bg-yellow-600 transition">
                Get Started
            </a>
            <a href="visitor/register.php" class="border border-white px-6 py-3 rounded-xl font-bold hover:bg-white hover:text-primary transition">
                Visitor Registration
            </a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-white py-6 text-center text-sm text-gray-500">
    <p>
        &copy; <?php echo date('Y'); ?> LibMuseTrack-Q. Sultan Kudarat Provincial Library and Museum.
    </p>
</footer>

</body>
</html>
