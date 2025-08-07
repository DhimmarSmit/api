<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>All Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <!-- Header -->
    <div class="bg-primary text-white p-3 mb-3">
        <h2 class="m-0">All Posts</h2>
    </div>

    <!-- Action Buttons -->
    <div class="container mb-3">
        <a href="/addpost" class="btn btn-primary me-2">Add New</a>
        <button class="btn btn-danger" id="Button">Logout</button>
    </div>

    <!-- Table -->
    <div id="postContainer"></div>
    <div class="modal fade" id="singlePostModal" tabindex="-1" aria-labelledby="singlePostLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="singlePostLabel">Single Post</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    ...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    {{-- update-modal --}}
    <div id="postContainer"></div>
    <div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="updatePostLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="updatePostLabel">Update Post</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="updateform">
                    <div class="modal-body">

                        <input type="hidden" id="postId" class="form-control" value="">
                        <b>Title</b><input type="text" id="postTitle" class="form-control" value="">
                        <b>Description</b><input type="text" id="postBody" class="form-control" value="">
                        <img id="showImage" width="150px" class="my-2">
                        <b>Upload Image</b><input type="file" id="postImage" class="form-control" value="">

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <input type="submit" value="Save Changes" class="btn btn-primary">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (optional for functionality) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelector('#Button').addEventListener('click', function() {
            const token = localStorage.getItem('api_token');

            fetch('/api/logout', {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                })
                //if we successfully logout then return response in json
                .then(response => response.json())
                .then(data => {
                    console.log(data);
                    window.location.href = "http://localhost:8000/";
                });
        });

        function loadData() {
            const token = localStorage.getItem('api_token');

            fetch('/api/posts', {
                    method: 'GET',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                })
                //if we successfully logout then return response in json
                .then(response => response.json())
                .then(data => {
                    console.log(data.data.posts);
                    var allpost = data.data.posts;

                    const postContainer = document.querySelector('#postContainer');

                    var tabledata = `<table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>View</th>
                    <th>Update</th>
                    <th>Delete</th>
                </tr>
            </thead>`;

                    allpost.forEach(post => {
                        tabledata += `<tbody>
                <tr>
                    <td><img src="/uploads/${post.image}" width="150px" /></td>
                    <td>${post.title}</td>
                    <td>${post.description}</td>
                    <td><button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-post="${post.id}" data-bs-target="#singlePostModal">View</button></td>
                    <td><button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-post="${post.id}" data-bs-target="#updateModal">Update</button></td>
                    <td><button onclick="deletePost(${post.id})" class="btn btn-danger btn-sm">Delete</button></td>
                </tr>
            </tbody>`;
                    })

                    tabledata += `</table>`;

                    postContainer.innerHTML = tabledata;
                });
        }
        loadData();
    </script>
    <script>
        var singleModal = document.querySelector('#singlePostModal');

        if (singleModal) {
            singleModal.addEventListener('show.bs.modal', event => {
                const button = event.relatedTarget

                const modalBody = document.querySelector("#singlePostModal .modal-body");
                modalBody.innerHTML = "";

                const id = button.getAttribute('data-bs-post')

                const token = localStorage.getItem('api_token');

                fetch(`/api/posts/${id}`, {
                        method: 'GET',
                        headers: {
                            'Authorization': `Bearer ${token}`,
                            'Accept': 'application/json'
                        }
                    })
                    //if we successfully logout then return response in json
                    .then(response => response.json())
                    .then(data => {
                        const post = data.data.post[0];

                        modalBody.innerHTML = `
                        Title : ${post.title}
                        <br>
                        Description : ${post.description}
                        <br>
                        <img width="150px" src="http://localhost:8000/uploads/${post.image}"/>
                    `;
                    });
            })
        }
    </script>
    <script>
        var updateModal = document.querySelector('#updateModal');

        if (updateModal) {
            updateModal.addEventListener('show.bs.modal', event => {
                const button = event.relatedTarget

                const id = button.getAttribute('data-bs-post');
                console.log(id);

                const token = localStorage.getItem('api_token');

                fetch(`/api/posts/${id}`, {
                        method: 'GET',
                        headers: {
                            'Authorization': `Bearer ${token}`,
                            'Accept': 'application/json'
                        }
                    })
                    //if we successfully logout then return response in json
                    .then(response => response.json())
                    .then(data => {
                        const post = data.data.post[0];

                        document.querySelector("#postId").value = post.id;
                        document.querySelector("#postTitle").value = post.title;
                        document.querySelector("#postBody").value = post.description;
                        document.querySelector("#showImage").src = `/uploads/${post.image}`;
                    });
            });

        }


        //UPDATE POST
        var updateform = document.querySelector("#updateform");

        updateform.onsubmit = async (e) => {
            e.preventDefault();

            const token = localStorage.getItem('api_token');

            const postid = document.querySelector('#postId').value;
            const title = document.querySelector('#postTitle').value;
            const description = document.querySelector('#postBody').value;

            var formData = new FormData();
            formData.append('id', postid);
            formData.append('title', title);
            formData.append('description', description);

            const imageFile = document.querySelector('#postImage').files[0];
            if (imageFile) {
                formData.append('image', imageFile);
            }

            let response = await fetch(`/api/posts/${postid}`, {
                method: 'POST',
                body: formData,
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json',
                    'X-HTTP-Method-Override': 'PUT'
                }
            });

            let data = await response.json();
            console.log(data);
            window.location.href = "http://localhost:8000/allposts";

        };
        //delete post
        async function deletePost(postId) {
            const token = localStorage.getItem('api_token');

            let response = await fetch(`/api/posts/${postId}`, {
                method: 'DELETE',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json',

                }
            });

            let data = await response.json();
            console.log(data);
            window.location.href = "http://localhost:8000/allposts";
        }
    </script>
</body>

</html>

{{-- //work is to check when we are login we can't go to the dirctly login page and similar if we arent login in then we cant go to details page --}}