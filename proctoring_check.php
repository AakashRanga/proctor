<?php 
include 'access.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Exam Proctoring Verification</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="stylesheet/style.css">

    <style>
        body {
            background: #0f172a;
            color: white;
            font-family: Arial;
        }

        .container {
            margin-top: 10px;
            /* max-width: 600px; */
            
        }

        .box {
            background: #1e293b;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
        }

        .video-preview {
            width: 100%;
            height: 450px;
            border-radius: 12px;
            background: black;
            margin-bottom: 20px;
            object-fit: cover;
        }

        .btn-start {
            background: #10b981;
            font-weight: bold;
            padding: 12px 25px;
        }
    </style>
</head>

<body>
    
    <div class="container">
        <div class="box shadow-lg">
            <h2 class="mb-3">Proctoring Check</h2>
            <p class="text-secondary">
                Camera & Screen access is required before starting the exam.
            </p>

            <video id="previewCam" class="video-preview" autoplay muted></video>

            <button id="start" class="btn btn-start mt-3">Start Verification</button>

            <div id="status" class="mt-3 text-warning"></div>
        </div>
    </div>

    <!-- Correct LiveKit CDN -->
    <script src="https://unpkg.com/livekit-client/dist/livekit-client.umd.js"></script>

    <script>
        const token = "<?= $LIVEKIT_TOKEN ?>";
        const roomName = "<?= $LIVEKIT_ROOM ?>";
        const serverUrl = "wss://lms.saveetha.com"; // your server

        const previewCam = document.getElementById("previewCam");
        const statusBox = document.getElementById("status");
        const startBtn = document.getElementById("start");

        let cameraTrack = null;
        let screenTrack = null;
        let room = null;

        // ---------------------- CAMERA ACCESS ----------------------
        async function askCamera() {
            try {
                const camStream = await navigator.mediaDevices.getUserMedia({ video: true });
                
                previewCam.srcObject = camStream;
                cameraTrack = camStream.getVideoTracks()[0];

                // 🔍 Detect camera turned OFF manually
                cameraTrack.onended = () => {
                    alert("❌ Camera was turned off! Exam terminated.");
                    window.location.href = "proctoring_check.php?reason=camera_off";
                };

                return true;

            } catch (err) {
                statusBox.innerText = "❌ Camera access denied.";
                return false;
            }
        }

        // ---------------------- SCREEN ACCESS ----------------------
        async function askScreen() {
            try {
                const screenStream = await navigator.mediaDevices.getDisplayMedia({ video: true });
                screenTrack = screenStream.getVideoTracks()[0];

                // 🔍 Detect stop sharing instantly
                screenTrack.onended = () => {
                    alert("❌ Screen sharing stopped! Exam terminated.");
                    window.location.href = "proctoring_check.php?reason=screen_off";
                };

                // 🔍 Only allow ENTIRE SCREEN
                const label = screenTrack.label.toLowerCase();

                if (!label.includes("screen")) {
                    statusBox.innerHTML = "❌ You selected Window/Tab. Please choose <b>Entire Screen</b>.";

                    screenTrack.stop(); // cancel sharing
                    return false;
                }

                return true;

            } catch (err) {
                statusBox.innerText = "❌ Screen access denied.";
                return false;
            }
        }

        // ---------------------- PROCTORING BOT (Extra Safety) ----------------------
        function startProctoringBot() {
            setInterval(() => {

                // Camera live check
                if (!cameraTrack || cameraTrack.readyState !== "live") {
                    alert("❌ Camera stopped! Exam terminated.");
                    window.location.href = "proctoring_check.php?reason=camera_inactive";
                }

                // Screen live check
                if (!screenTrack || screenTrack.readyState !== "live") {
                    alert("❌ Screen sharing inactive! Exam terminated.");
                    window.location.href = "proctoring_check.php?reason=screen_inactive";
                }

            }, 1000); // every 1 second
        }

        // ---------------------- START BUTTON ----------------------
        startBtn.addEventListener("click", async () => {
            startBtn.disabled = true;
            statusBox.innerText = "Requesting permissions...";

            const camAllowed = await askCamera();
            if (!camAllowed) {
                startBtn.disabled = false;
                return;
            }

            const screenAllowed = await askScreen();
            if (!screenAllowed) {
                startBtn.disabled = false;
                return;
            }

            statusBox.innerText = "Connecting to proctoring server...";

            // LiveKit Room Connect
            room = new LiveKit.Room({
                adaptiveStream: true,
                dynacast: true
            });

            await room.connect(serverUrl, token);

            await room.localParticipant.publishTrack(cameraTrack);
            await room.localParticipant.publishTrack(screenTrack);

            statusBox.innerText = "✔ Verified! Redirecting to exam...";

            // Start continuous monitoring
            startProctoringBot();

            setTimeout(() => {
                window.location.href = "exam_dashboard.php";
            }, 1200);
        });
    </script>
</body>

</html>
