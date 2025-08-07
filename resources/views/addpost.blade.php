<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Create Post</h4>
            </div>
            <div class="card-body">
                <form id="addForm" method="POST" enctype="multipart/form-data">

                    <!-- Title -->
                    <div class="mb-3">
                        <input type="text" id="title" name="title" class="form-control" placeholder="Title"
                            required>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <textarea name="description" id="description" class="form-control" placeholder="Description" rows="3" required></textarea>
                    </div>

                    <!-- File Input -->
                    <div class="mb-3">
                        <input type="file" id="image" name="image" class="form-control">
                    </div>

                    <!-- Buttons -->
                    <div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                        <a href="/allposts" class="btn btn-secondary">Back</a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
        var addform = document.querySelector("#addForm");

        addform.onsubmit = async (e) => {
            e.preventDefault();

            const token = localStorage.getItem('api_token');

            const title = document.querySelector('#title').value;
            const description = document.querySelector('#description').value;
            const image = document.querySelector('#image').files[0]; 

            var formData = new FormData();
            formData.append('title',title);
            formData.append('description',description);
            formData.append('image',image);

            let response = await fetch('/api/posts', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                })
                //if we successfully logout then return response in json
                .then(response => response.json())
                .then(data => {
                    console.log(data);
                    window.location.href = "http://localhost:8000/allposts";
                });
        }
    </script>
</body>

</html>
