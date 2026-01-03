<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Proctor - Admin Dashboard</title>
    <link rel="shortcut icon" href="../images/favicon.ico" type="image/x-icon" />
    <link rel="stylesheet" href="stylesheet/style.css">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        body {
            background-color: #f9fafb;
            font-family: 'Roboto', sans-serif;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: #fff;
            border-right: 1px solid #dee2e6;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.05);
            flex-shrink: 0;
        }

        .sidebar .nav-link.active {
            background-color: #e7f1ff;
            color: #0d6efd;
            font-weight: 600;
        }

        .sidebar .nav-link {
            color: #495057;
            border-radius: 0.5rem;
        }

        .sidebar .nav-link:hover {
            background-color: #f1f3f5;
        }

        .avatar {
            height: 80px;
            width: 80px;

            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            overflow-x: hidden;
        }

        .btn-graded {
            background: linear-gradient(rgb(140, 198, 87) 0%, rgb(111, 173, 59) 100%);
            color: white;
            box-shadow: rgba(255, 255, 255, 0.4) 0px 1px 0px inset, rgba(0, 0, 0, 0.2) 0px 1px 2px;
            border: 1px solid rgba(0, 0, 0, 0.2);
            min-width: 100px;
            text-align: center;
        }

        .student-answer-block {
            word-wrap: break-word;
            overflow-wrap: break-word;
            white-space: pre-wrap;
            background-color: #f8f9fa;
        }

        .pdf-viewer {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
        }

        .pdf-viewer iframe {
            width: 100%;
            height: 500px;
            border: none;
            border-radius: 8px;
        }

        .sidebar .nav-link {
            padding: 15px !important;
        }

        #content-scroll {
            height: 100%;
            max-height: 721px;
            overflow-y: scroll;
        }

        /* Responsive file list styling */
        .uploaded-file-item {
            transition: background 0.2s ease, transform 0.1s ease;
            word-break: break-word;
            flex-wrap: wrap;
        }

        .uploaded-file-item:hover {
            background: #f1f3f5;
            transform: scale(1.01);
        }

        .uploaded-file-item a {
            display: block;
            overflow-wrap: break-word;
            white-space: normal;
        }

        @media (max-width: 991.98px) {

            /* For small and medium screens */
            .uploaded-file-item {
                flex-direction: column;
                align-items: flex-start !important;
                text-align: left;
            }

            .uploaded-file-item i {
                margin-bottom: 6px;
            }

            .uploaded-file-item a {
                width: 100%;
            }
        }
    </style>
    <style>
        /* .bi-book::before {
            color: #0d6efd !important;

        }

        .bi-book {
            background: rgba(59, 130, 246, 0.15);
            padding: 7px;
            border-radius: 53%;
            font-size: medium !important;
        }

        .bi-file-earmark-text {
            background: rgba(16, 185, 129, 0.15);
            color: rgb(0, 0, 0);
            padding: 7px;
            border-radius: 53%;
            font-size: medium !important;
        }

        .bi-check2-circle {
            background: rgba(139, 92, 246, 0.15);
            color: rgb(0, 0, 0);
            padding: 7px;
            border-radius: 53%;
            font-size: medium !important;
        }

        .bi-calendar3 {
            background: rgba(249, 115, 22, 0.15);
            color: rgb(0, 0, 0);
            padding: 7px;
            border-radius: 53%;
            font-size: medium !important;
        } */

        .card-header {
            background: linear-gradient(rgb(233, 233, 233) 0%, rgb(196, 196, 196) 100%);
        }
    </style>
    <style>
        /* Section background fade */
        .content-bg {
            background: linear-gradient(180deg,
                    #ffffff 0%,
                    #f8f9fb 40%,
                    #f1f3f6 100%);
            min-height: 100vh;
        }

        /* Grid box base */
        .grid-box {
            background: linear-gradient(145deg,
                    rgba(255, 255, 255, 0.95),
                    rgba(245, 247, 250, 0.95));
            border-radius: 16px;
            padding: 24px;
            box-shadow:
                0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            min-height: 180px;
            /* adjustable height */
        }

        /* Larger box */
        .grid-box-lg {
            min-height: 280px;
        }

        /* Hover effect */
        .grid-box:hover {
            transform: translateY(-6px);
            box-shadow:
                0 16px 40px rgba(0, 0, 0, 0.12);
        }

        /* Typography */
        .box-title {
            font-weight: 600;
            margin-bottom: 10px;
            color: #212529;
        }

        .box-text {
            color: #6c757d;
            font-size: 0.95rem;
        }
    </style>
    <style>
        /* Icon badge base */
        .icon-badge {
            position: absolute;
            top: 16px;
            right: 16px;
            /* ⬅ move to right */
            left: auto;
            /* ⬅ remove left */
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: #fff;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
            backdrop-filter: blur(6px);
        }


        /* Icon colors */
        .bg-users {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
        }

        .bg-revenue {
            background: linear-gradient(135deg, #22c55e, #16a34a);
        }

        .bg-orders {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .bg-analytics {
            background: linear-gradient(135deg, #8b5cf6, #6d28d9);
        }

        .bg-notify {
            background: linear-gradient(135deg, #ef4444, #b91c1c);
        }

        /* Push text down */
        .glass-box h5 {
            margin-top: 0px;
        }

        /* Root variables */
        :root {
            --bg-main: linear-gradient(180deg, #ffffff, #f3f4f6);
            --glass-bg: rgba(255, 255, 255, 0.55);
            --glass-border: rgba(255, 255, 255, 0.3);
            --text-main: #212529;
        }

        /* Dark mode */
        .dark-mode {
            --bg-main: linear-gradient(180deg, #0f172a, #020617);
            --glass-bg: rgba(15, 23, 42, 0.6);
            --glass-border: rgba(255, 255, 255, 0.08);
            --text-main: #e5e7eb;
        }

        /* Section fade */
        .glass-section {
            background: var(--bg-main);
            min-height: 100vh;
            transition: background 0.4s ease;
        }

        /* Glass box */
        .glass-box {
            background: var(--glass-bg);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-radius: 18px;
            padding: 24px;
            padding-right: 80px;
            border: 1px solid var(--glass-border);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            color: var(--text-main);
            transition: all 0.3s ease;
            min-height: 180px;
        }

        /* Larger box */
        .glass-box-lg {
            min-height: 300px;
        }

        /* Hover animation */
        .glass-box:hover {
            transform: translateY(-6px) scale(1.01);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.25);
        }

        .glass-box h5 {
            font-weight: 600;
            margin-bottom: 10px;
        }

        .glass-box p {
            opacity: 0.85;
        }

        /* .icon-badge i {
            font-size: 1.6rem;
        } */
        a {
            text-decoration: none;
        }
    </style>

</head>

<body>
    <div class="d-flex">

        <!-- Main Content -->
        <div class="main-content d-flex flex-column flex-grow-1">

            <?php include 'header.php'; ?>

            <main class="container-fluid p-4 glass-section" id="content-scroll">

                <!-- Theme Toggle -->
                <div class=" d-flex justify-content-between mb-3">
                    <h4>Dashboard</h4>
                    <button class="btn btn-sm btn-outline-secondary" id="themeToggle">
                        🌙 Toggle Theme
                    </button>
                </div>

                <div class="">
                    <div class="row g-4">

                        <div class="col-12 col-sm-6 col-md-4 col-xl-3">
                            <div class="glass-box h-100 position-relative">

                                <div class="icon-badge bg-users">
                                    <i class="bi bi-people-fill"></i>
                                </div>

                                <h5>Users</h5>
                                <p>Active users</p>
                            </div>
                        </div>


                         <div class="col-12 col-sm-6 col-md-4 col-xl-3">
                            <a href="subjectroom.php">
                                <div class="glass-box h-100">

                                    <div class="icon-badge bg-users">
                                        <i class="bi bi-book-half"></i>
                                    </div>

                                    <h5>Courses</h5>
                                    <p>Course List</p>
                                </div>
                            </a>
                        </div>


                         <div class="col-12 col-sm-6 col-md-4 col-xl-3">
                            <div class="glass-box h-100">
                                <div class="icon-badge bg-users">
                                    <i class="bi bi-incognito"></i></i>
                                </div>

                                <h5>Violation</h5>
                                <p>Test Violation</p>
                            </div>
                        </div>

                         <div class="col-12 col-sm-6 col-md-4 col-xl-3">
                            <div class="glass-box">
                                <div class="icon-badge bg-users">
                                    <i class="bi bi-graph-up-arrow"></i>
                                </div>

                                <h5>Analytics</h5>
                                <p>Traffic overview & performance</p>
                            </div>
                        </div>

                         <div class="col-12 col-sm-6 col-md-4 col-xl-3">
                            <div class="glass-box">
                                <div class="icon-badge bg-users">
                                    <i class="bi bi-bell-fill"></i>
                                </div>
                                <h5>Notifications</h5>
                                <p>Latest system updates</p>
                            </div>
                        </div>

                    </div>
                </div>

            </main>
        </div>


    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const dropArea = document.getElementById('drop-area');
        const fileInput = document.getElementById('fileInput');
        const preview = document.getElementById('preview');

        // Trigger file selection when 'Browse' is clicked
        fileInput.addEventListener('change', handleFiles);

        // Prevent default browser behavior
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, e => e.preventDefault(), false);
        });

        // Highlight on drag
        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => dropArea.classList.add('bg-light'), false);
        });
        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => dropArea.classList.remove('bg-light'), false);
        });

        // Handle file drop
        dropArea.addEventListener('drop', e => {
            const dt = e.dataTransfer;
            const files = dt.files;
            handleFiles({
                target: {
                    files
                }
            });
        });

        // Handle and preview files
        function handleFiles(e) {
            const files = e.target.files;
            preview.innerHTML = '';

            Array.from(files).forEach(file => {
                const fileType = file.type;

                // Create a preview container
                const fileContainer = document.createElement('div');
                fileContainer.classList.add('d-flex', 'align-items-center', 'gap-2', 'border', 'rounded', 'p-2');
                fileContainer.style.width = 'fit-content';

                if (fileType.startsWith('image/')) {
                    // Show thumbnail for images
                    const reader = new FileReader();
                    reader.onload = e => {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.style.width = '80px';
                        img.style.height = '80px';
                        img.style.objectFit = 'cover';
                        img.classList.add('rounded');
                        fileContainer.appendChild(img);

                        const span = document.createElement('span');
                        span.textContent = file.name;
                        span.classList.add('small');
                        fileContainer.appendChild(span);
                    };
                    reader.readAsDataURL(file);
                } else {
                    // Use a file icon for non-images
                    const icon = document.createElement('i');
                    icon.className = 'bi bi-file-earmark-text fs-3 text-secondary';
                    const fileName = document.createElement('span');
                    fileName.textContent = file.name;
                    fileName.classList.add('small');
                    fileContainer.appendChild(icon);
                    fileContainer.appendChild(fileName);
                }

                preview.appendChild(fileContainer);
            });
        }
    </script>
    <script>
        document.getElementById("themeToggle").addEventListener("click", () => {
            document.body.classList.toggle("dark-mode");
        });
    </script>




</body>

</html>