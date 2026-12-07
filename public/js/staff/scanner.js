const scanner = new Html5Qrcode("qr-reader");

const startButton = document.getElementById("start-camera");
const stopButton = document.getElementById("stop-camera");
const codeInput = document.getElementById("code");
const verifyForm = document.getElementById("verify-form");
const cameraMessage = document.getElementById("camera-message");

let scanning = false;


// 1. Start Camera

async function startCamera() {

    startButton.disabled = true;

    try {

        cameraMessage.textContent = "";

        await scanner.start(
            { facingMode: "environment" },
            {
                fps: 10,
                qrbox: 250
            },
            onScanSuccess
        );

        scanning = true;

        stopButton.disabled = false;

    } catch (error) {

        cameraMessage.textContent =
            "Unable to open camera. Please check camera permissions.";

        startButton.disabled = false;
    }
}


// 2. Stop Camera

async function stopCamera() {

    if (!scanning) {
        return;
    }

    await scanner.stop();

    scanning = false;

    startButton.disabled = false;
    stopButton.disabled = true;
}


// 3. Scan QR Code

async function onScanSuccess(decodedText) {

    if (!scanning) {
        return;
    }

    scanning = false;

    codeInput.value = decodedText;

    try {

        await scanner.stop();

    } finally {

        verifyForm.requestSubmit();
    }
}


startButton.addEventListener("click", startCamera);

stopButton.addEventListener("click", stopCamera);