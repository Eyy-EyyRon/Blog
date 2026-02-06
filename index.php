<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>One Page Blog Demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .blog-post { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .comment-box { background: #fff; border: 1px solid #ddd; padding: 15px; border-radius: 5px; margin-bottom: 10px; }
        .role-switcher { position: fixed; top: 10px; right: 10px; z-index: 1000; }
        .fade-enter-active, .fade-leave-active { transition: opacity 0.5s; }
        .fade-enter, .fade-leave-to { opacity: 0; }
    </style>
</head>
<body>

<div id="app">
    <div class="role-switcher card p-2">
        <label class="small fw-bold">Simulate Role:</label>
        <select v-model="userRole" class="form-select form-select-sm">
            <option value="public">Public User</option>
            <option value="admin">Admin User</option>
        </select>
    </div>

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1">DevBlog</span>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <article class="blog-post mb-5">
                    <h1 class="display-5 fw-bold">The Future of Web Development</h1>
                    <p class="text-muted">Posted on Feb 6, 2026 by Gemini</p>
                    <hr>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                    <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
                </article>

                <section>
                    <h3 class="mb-4">Comments (<span v-text="comments.length"></span>)</h3>

                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Leave a comment</h5>
                            <form @submit.prevent="addComment">
                                <div class="mb-3">
                                    <input type="text" class="form-control" v-model="newComment.author" placeholder="Your Name" required>
                                </div>
                                <div class="mb-3">
                                    <textarea class="form-control" v-model="newComment.content" rows="3" placeholder="Join the discussion..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Post Comment</button>
                            </form>
                        </div>
                    </div>

                    <div v-if="loading" class="text-center">Loading comments...</div>
                    
                    <div v-for="(comment, index) in comments" :key="comment.id" class="comment-box">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold mb-0 text-primary">{{ comment.author }}</h6>
                            <small class="text-muted">{{ comment.created_at }}</small>
                        </div>
                        
                        <p v-if="editingId !== comment.id" class="mb-1">{{ comment.content }}</p>

                        <div v-if="editingId === comment.id">
                            <textarea class="form-control mb-2" v-model="editContent"></textarea>
                            <button class="btn btn-sm btn-success" @click="updateComment(comment.id)">Save</button>
                            <button class="btn btn-sm btn-secondary" @click="cancelEdit">Cancel</button>
                        </div>

                        <div v-if="userRole === 'admin' && editingId !== comment.id" class="mt-2 border-top pt-2">
                            <button class="btn btn-sm btn-outline-warning me-1" @click="startEdit(comment)">Edit</button>
                            <button class="btn btn-sm btn-outline-danger" @click="deleteComment(comment.id)">Delete</button>
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2.6.14/dist/vue.js"></script>

<script>
    new Vue({
        el: '#app',
        data: {
            userRole: 'public', // Default role
            comments: [],
            newComment: { author: '', content: '' },
            loading: true,
            editingId: null,
            editContent: ''
        },
        mounted() {
            this.fetchComments();
        },
        methods: {
            // Requirement: Showcase jQuery inside Vue
            fetchComments() {
                const self = this;
                // Using jQuery GET
                $.get('api.php', function(data) {
                    self.comments = data;
                    self.loading = false;
                });
            },
            addComment() {
                const self = this;
                // Using jQuery POST
                $.post('api.php', this.newComment, function(response) {
                    self.newComment.author = '';
                    self.newComment.content = '';
                    self.fetchComments(); // Refresh list
                }, 'json');
            },
            deleteComment(id) {
                if(!confirm('Are you sure?')) return;
                
                const self = this;
                // Using jQuery AJAX for Delete
                $.ajax({
                    url: 'api.php',
                    type: 'DELETE',
                    data: JSON.stringify({ id: id }),
                    contentType: 'application/json',
                    success: function(result) {
                        self.fetchComments();
                    }
                });
            },
            startEdit(comment) {
                this.editingId = comment.id;
                this.editContent = comment.content;
            },
            cancelEdit() {
                this.editingId = null;
                this.editContent = '';
            },
            updateComment(id) {
                const self = this;
                // Using jQuery AJAX for PUT
                $.ajax({
                    url: 'api.php',
                    type: 'PUT',
                    data: JSON.stringify({ id: id, content: self.editContent }),
                    contentType: 'application/json',
                    success: function(result) {
                        self.editingId = null;
                        self.fetchComments();
                    }
                });
            }
        }
    });
</script>
</body>
</html>