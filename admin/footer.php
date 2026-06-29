        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
                const ctx = document.getElementById('myChart');

                new Chart(ctx, {
                        type: 'bar',
                        data: {
                                labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
                                datasets: [{
                                        label: '# of Votes',
                                        data: [12, 19, 3, 5, 2, 3],
                                        borderWidth: 1
                                }]
                        },
                        options: {
                                scales: {
                                        y: {
                                                beginAtZero: true
                                        }
                                }
                        }
                });



                const pieData = {
                        labels: ['Bookings', 'Employes', 'Customers'],
                        datasets: [{
                                label: 'My First Dataset',
                                data: [
                                        <?= $totalBookings ?>,
                                        <?= $totalEmployees ?>,
                                        <?= $totalCustomers ?>
                                ],
                                backgroundColor: [
                                        'rgb(255, 99, 132)',
                                        'rgb(54, 162, 235)',
                                        'rgb(255, 205, 86)'
                                ],
                                hoverOffset: 4
                        }]
                };

                new Chart(document.getElementById('pieChart'), {
                        type: 'pie',
                        data: pieData
                });
        </script>
        <script>
                let cropper = null;
                let stream = null;

                const imageInput = document.getElementById("imageInput");
                const previewImage = document.getElementById("previewImage");
                const video = document.getElementById("video");
                const canvas = document.getElementById("canvas");
                const cropBtn = document.getElementById("cropBtn");


                // Upload Image
                imageInput.addEventListener("change", function(e) {

                        const file = e.target.files[0];

                        if (!file) return;

                        const reader = new FileReader();

                        reader.onload = function(event) {

                                previewImage.src = event.target.result;

                                previewImage.onload = function() {

                                        if (cropper) {
                                                cropper.destroy();
                                        }

                                        cropper = new Cropper(previewImage, {
                                                aspectRatio: 1,
                                                viewMode: 1,
                                                autoCropArea: 1,
                                                responsive: true,
                                                dragMode: "move"
                                        });

                                };

                        };

                        reader.readAsDataURL(file);

                });


                // Open Camera
                document.getElementById("startCamera").addEventListener("click", async function() {

                        try {

                                stream = await navigator.mediaDevices.getUserMedia({
                                        video: true
                                });

                                video.srcObject = stream;

                                document.getElementById("cameraContainer").classList.remove("d-none");
                                document.getElementById("captureBtn").classList.remove("d-none");

                        } catch (e) {

                                alert("Camera permission denied.");

                        }

                });


                // Capture Image
                document.getElementById("captureBtn").addEventListener("click", function() {

                        canvas.width = video.videoWidth;
                        canvas.height = video.videoHeight;

                        const ctx = canvas.getContext("2d");

                        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

                        const image = canvas.toDataURL("image/png");

                        previewImage.src = image;

                        previewImage.onload = function() {

                                if (cropper) {
                                        cropper.destroy();
                                }

                                cropper = new Cropper(previewImage, {
                                        aspectRatio: 1,
                                        viewMode: 1,
                                        autoCropArea: 1
                                });

                        };

                        if (stream) {

                                stream.getTracks().forEach(track => track.stop());

                        }

                        document.getElementById("cameraContainer").classList.add("d-none");

                });


                // Crop & Submit
                cropBtn.addEventListener("click", function() {

                        if (!cropper) {

                                alert("Please upload or capture image first.");
                                return;

                        }

                        const croppedCanvas = cropper.getCroppedCanvas({
                                width: 300,
                                height: 300
                        });

                        const croppedImage = croppedCanvas.toDataURL("image/png");

                        // Hidden input
                        document.getElementById("cropped_image").value = croppedImage;

                        // Profile preview
                        document.querySelector(".profile-img").src = croppedImage;

                        // Form Submit
                        cropBtn.closest("form").submit();

                });
        </script>

        <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
        <script src="https://cdn.datatables.net/2.3.8/js/dataTables.js"></script>
        <script src="https://cdn.datatables.net/2.3.8/js/dataTables.bootstrap5.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>

        <script src="js/script.js"></script>


        </body>

        </html>