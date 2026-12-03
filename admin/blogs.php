<?php
/**
 * Admin Panel - Blog Posts CRUD Manager
 */

define('SECURE_ACCESS', true);
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin_login();

$alert_msg = '';
$alert_type = 'success';
$action = isset($_GET['action']) ? clean($_GET['action']) : '';
$blog_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$csrf_token = generate_csrf_token();

// --------------------------------------------------
// AJAX MEDIA UPLOAD ENDPOINT FOR EDITOR
// --------------------------------------------------
if ($action === 'upload_media') {
    // Validate CSRF token for security (passed either via POST or HTTP header)
    $submitted_csrf = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : (isset($_SERVER['HTTP_X_CSRF_TOKEN']) ? $_SERVER['HTTP_X_CSRF_TOKEN'] : '');
    if (!verify_csrf_token($submitted_csrf)) {
        header('Content-Type: application/json');
        http_response_code(403);
        echo json_encode(['error' => 'Security validation failed (CSRF).']);
        exit;
    }

    if (isset($_FILES['media']) && $_FILES['media']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'mp4', 'webm'];
        $upload_res = upload_file($_FILES['media'], 'uploads/blogs', $allowed, 104857600); // 100MB limit for local videos
        if ($upload_res['status']) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'url' => BASE_URL . $upload_res['filename']
            ]);
            exit;
        } else {
            header('Content-Type: application/json');
            http_response_code(400);
            echo json_encode(['error' => $upload_res['message']]);
            exit;
        }
    } else {
        header('Content-Type: application/json');
        http_response_code(400);
        echo json_encode(['error' => 'No media file provided or file upload error occurred.']);
        exit;
    }
}


// Fetch Categories for form dropdown
try {
    $categories = $pdo->query("SELECT * FROM blog_categories ORDER BY name ASC")->fetchAll();
} catch (PDOException $e) {
    error_log("Failed to load categories for blog CRUD: " . $e->getMessage());
    $categories = [];
}

// --------------------------------------------------
// 1. DELETE ACTION
// --------------------------------------------------
if ($action === 'delete' && $blog_id > 0) {
    $submitted_csrf = isset($_GET['csrf']) ? clean($_GET['csrf']) : '';
    if (!verify_csrf_token($submitted_csrf)) {
        $alert_msg = 'Security check failed. Delete action blocked.';
        $alert_type = 'danger';
    } else {
        try {
            // Delete image file first
            $img_stmt = $pdo->prepare("SELECT featured_image FROM blogs WHERE id = ?");
            $img_stmt->execute([$blog_id]);
            $feat_img = $img_stmt->fetchColumn();
            if (!empty($feat_img) && file_exists(__DIR__ . '/../' . $feat_img)) {
                unlink(__DIR__ . '/../' . $feat_img);
            }

            $del_stmt = $pdo->prepare("DELETE FROM blogs WHERE id = ?");
            $del_stmt->execute([$blog_id]);
            $alert_msg = 'Blog article successfully deleted.';
            $action = ''; 
        } catch (PDOException $e) {
            error_log("Failed to delete blog: " . $e->getMessage());
            $alert_msg = 'Failed to delete blog article.';
            $alert_type = 'danger';
            $action = '';
        }
    }
}

// --------------------------------------------------
// 2. ADD & EDIT PROCESS (POST REQUEST)
// --------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($action === 'add' || $action === 'edit')) {
    $submitted_csrf = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if (!verify_csrf_token($submitted_csrf)) {
        $alert_msg = 'Security token validation failed. Action blocked.';
        $alert_type = 'danger';
    } else {
        $title = trim($_POST['title']);
        $slug = empty($_POST['slug']) ? slugify($title) : slugify($_POST['slug']);
        // CONTENT CAN CONTAIN HTML (TINYMCE/RICH EDITOR). We sanitize scripting tags using htmlspecialchars or save directly.
        // For rich blog content, we keep standard HTML formatting (p, h1, img) but prevent raw script injection.
        // Let's strip script tags only.
        $content = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', "", $_POST['content']);
        $category_id = intval($_POST['category_id']);
        $meta_title = trim($_POST['meta_title']);
        $meta_description = trim($_POST['meta_description']);
        $tags = trim($_POST['tags']);
        $status = trim($_POST['status']);

        // Check required
        if (empty($title) || empty($content)) {
            $alert_msg = 'Please complete all required fields (Title & Content).';
            $alert_type = 'danger';
        } else {
            // Handle Featured Image Upload
            $featured_image_path = '';
            if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
                // If editing, delete previous image first
                if ($action === 'edit' && $blog_id > 0) {
                    $old_img_stmt = $pdo->prepare("SELECT featured_image FROM blogs WHERE id = ?");
                    $old_img_stmt->execute([$blog_id]);
                    $old_img = $old_img_stmt->fetchColumn();
                    if (!empty($old_img) && file_exists(__DIR__ . '/../' . $old_img)) {
                        unlink(__DIR__ . '/../' . $old_img);
                    }
                }
                
                $upload_res = upload_file($_FILES['featured_image'], 'uploads/blogs', ['jpg', 'jpeg', 'png'], 52428800); // Limit 50MB
                if ($upload_res['status']) {
                    $featured_image_path = $upload_res['filename'];
                } else {
                    $alert_msg = 'Image upload failed: ' . $upload_res['message'];
                    $alert_type = 'danger';
                }
            }

            // Proceed if no errors
            if ($alert_type !== 'danger') {
                try {
                    if ($action === 'add') {
                        // Check duplicate slug
                        $dup_stmt = $pdo->prepare("SELECT COUNT(*) FROM blogs WHERE slug = ?");
                        $dup_stmt->execute([$slug]);
                        if ($dup_stmt->fetchColumn() > 0) {
                            $slug = $slug . '-' . time(); // Append time to slug if duplicate
                        }

                        $ins_sql = "INSERT INTO blogs (title, slug, content, category_id, featured_image, meta_title, meta_description, tags, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                        $stmt = $pdo->prepare($ins_sql);
                        $stmt->execute([$title, $slug, $content, $category_id > 0 ? $category_id : null, $featured_image_path, $meta_title, $meta_description, $tags, $status]);
                        $alert_msg = 'Blog article created successfully!';
                        $action = ''; 
                    } else { // EDIT
                        // Check duplicate slug elsewhere
                        $dup_stmt = $pdo->prepare("SELECT COUNT(*) FROM blogs WHERE slug = ? AND id != ?");
                        $dup_stmt->execute([$slug, $blog_id]);
                        if ($dup_stmt->fetchColumn() > 0) {
                            $slug = $slug . '-' . time();
                        }

                        if (!empty($featured_image_path)) {
                            $upd_sql = "UPDATE blogs SET title = ?, slug = ?, content = ?, category_id = ?, featured_image = ?, meta_title = ?, meta_description = ?, tags = ?, status = ? WHERE id = ?";
                            $stmt = $pdo->prepare($upd_sql);
                            $stmt->execute([$title, $slug, $content, $category_id > 0 ? $category_id : null, $featured_image_path, $meta_title, $meta_description, $tags, $status, $blog_id]);
                        } else {
                            $upd_sql = "UPDATE blogs SET title = ?, slug = ?, content = ?, category_id = ?, meta_title = ?, meta_description = ?, tags = ?, status = ? WHERE id = ?";
                            $stmt = $pdo->prepare($upd_sql);
                            $stmt->execute([$title, $slug, $content, $category_id > 0 ? $category_id : null, $meta_title, $meta_description, $tags, $status, $blog_id]);
                        }
                        $alert_msg = 'Blog article updated successfully!';
                        $action = ''; 
                    }
                } catch (PDOException $e) {
                    error_log("Failed to save blog CRUD: " . $e->getMessage());
                    $alert_msg = 'Database error occurred. Failed to save blog.';
                    $alert_type = 'danger';
                }
            }
        }
    }
}

// --------------------------------------------------
// 3. FETCH INDIVIDUAL RECORD (FOR FORM VALUE)
// --------------------------------------------------
$blog_record = [];
if ($action === 'edit' && $blog_id > 0) {
    try {
        $b_stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
        $b_stmt->execute([$blog_id]);
        $blog_record = $b_stmt->fetch();
        if (!$blog_record) {
            $alert_msg = 'Requested blog record not found.';
            $alert_type = 'danger';
            $action = '';
        }
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
    }
}

// --------------------------------------------------
// 4. FETCH LISTING DATA
// --------------------------------------------------
$blogs_list = [];
if (empty($action)) {
    try {
        $stmt = $pdo->query("SELECT b.*, c.name as category_name FROM blogs b LEFT JOIN blog_categories c ON b.category_id = c.id ORDER BY b.created_at DESC");
        $blogs_list = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Failed to list blogs: " . $e->getMessage());
    }
}

$admin_page = 'blogs';
$page_header = $action === 'add' ? 'Write Article' : ($action === 'edit' ? 'Modify Article' : 'Travel Articles Manager');
require_once __DIR__ . '/includes/header.php';
?>

<!-- Include Quill.js CDN in Form Views -->
<?php if ($action === 'add' || $action === 'edit'): ?>
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
          // Register custom HTML5 Video Blot for Quill
          var BlockEmbed = Quill.import('blots/block/embed');
          class VideoTagBlot extends BlockEmbed {
              static create(value) {
                  let node = super.create();
                  node.setAttribute('src', value);
                  node.setAttribute('controls', 'true');
                  node.setAttribute('class', 'blog-uploaded-video');
                  node.style.width = '100%';
                  node.style.borderRadius = '8px';
                  node.style.display = 'block';
                  node.style.margin = '20px auto';
                  return node;
              }
              static value(node) {
                  return node.getAttribute('src');
              }
          }
          VideoTagBlot.blotName = 'video-tag';
          VideoTagBlot.tagName = 'video';
          Quill.register(VideoTagBlot);

          var quill = new Quill('#blog-quill-editor', {
              theme: 'snow',
              modules: {
                  toolbar: {
                      container: [
                          [{ 'header': [1, 2, 3, false] }],
                          ['bold', 'italic', 'underline', 'strike'],
                          ['link', 'image', 'video', 'html'],
                          [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                          ['clean']
                      ],
                      handlers: {
                          image: imageHandler,
                          video: videoHandler,
                          html: htmlHandler
                      }
                  }
              }
          });

          // Sync Quill content with the hidden textarea before submit
          var form = document.querySelector('form');
          if (form) {
              form.addEventListener('submit', function (e) {
                  var contentTextarea = document.getElementById('blog-content');
                  if (contentTextarea) {
                      if (htmlMode && document.getElementById('blog-content-html-textarea')) {
                          contentTextarea.value = document.getElementById('blog-content-html-textarea').value;
                      } else {
                          contentTextarea.value = quill.root.innerHTML;
                      }
                  }
              });
          }

          // Custom Image Handler - Selects file, uploads to server, inserts img tag
          function imageHandler() {
              var input = document.createElement('input');
              input.setAttribute('type', 'file');
              input.setAttribute('accept', 'image/*');
              input.click();

              input.onchange = function() {
                  var file = input.files[0];
                  if (!file) return;

                  var range = quill.getSelection(true);
                  
                  uploadMedia(file, function(url) {
                      quill.insertEmbed(range.index, 'image', url);
                      quill.setSelection(range.index + 1);
                  }, function(err) {
                      alert('Image upload failed: ' + err);
                  });
              };
          }

          // Custom Video Handler - Offers choices to embed external video vs upload local video
          function videoHandler() {
              var selectionModal = document.createElement('div');
              selectionModal.style.position = 'fixed';
              selectionModal.style.top = '0';
              selectionModal.style.left = '0';
              selectionModal.style.width = '100vw';
              selectionModal.style.height = '100vh';
              selectionModal.style.backgroundColor = 'rgba(0, 0, 0, 0.5)';
              selectionModal.style.display = 'flex';
              selectionModal.style.alignItems = 'center';
              selectionModal.style.justifyContent = 'center';
              selectionModal.style.zIndex = '9999';

              var card = document.createElement('div');
              card.style.background = '#fff';
              card.style.padding = '30px';
              card.style.borderRadius = '12px';
              card.style.width = '450px';
              card.style.boxShadow = '0 10px 25px rgba(0,0,0,0.2)';
              card.style.fontFamily = 'var(--admin-font), sans-serif';

              var title = document.createElement('h5');
              title.innerText = 'Insert Video';
              title.style.margin = '0 0 15px 0';
              title.style.fontWeight = 'bold';
              card.appendChild(title);

              var btnContainer = document.createElement('div');
              btnContainer.style.display = 'flex';
              btnContainer.style.gap = '10px';
              btnContainer.style.marginBottom = '20px';

              var tabEmbed = document.createElement('button');
              tabEmbed.type = 'button';
              tabEmbed.className = 'btn btn-primary btn-sm flex-fill';
              tabEmbed.innerText = 'YouTube / Vimeo Link';
              
              var tabUpload = document.createElement('button');
              tabUpload.type = 'button';
              tabUpload.className = 'btn btn-outline-primary btn-sm flex-fill';
              tabUpload.innerText = 'Upload Local Video';

              btnContainer.appendChild(tabEmbed);
              btnContainer.appendChild(tabUpload);
              card.appendChild(btnContainer);

              var inputContainer = document.createElement('div');
              inputContainer.style.marginBottom = '20px';
              card.appendChild(inputContainer);

              var embedView = document.createElement('div');
              embedView.innerHTML = `
                  <label style="display:block; font-size:12px; font-weight:600; color:#555; margin-bottom:5px;">Paste YouTube / Vimeo Video URL</label>
                  <input type="text" class="form-control" placeholder="https://www.youtube.com/watch?v=..." style="width:100%;">
              `;
              inputContainer.appendChild(embedView);

              var uploadView = document.createElement('div');
              uploadView.style.display = 'none';
              uploadView.innerHTML = `
                  <label style="display:block; font-size:12px; font-weight:600; color:#555; margin-bottom:5px;">Select Video File (MP4, WebM - Max 100MB)</label>
                  <input type="file" accept="video/mp4, video/webm" class="form-control" style="width:100%;">
              `;
              inputContainer.appendChild(uploadView);

              var actionContainer = document.createElement('div');
              actionContainer.style.display = 'flex';
              actionContainer.style.justifyContent = 'flex-end';
              actionContainer.style.gap = '10px';

              var btnCancel = document.createElement('button');
              btnCancel.type = 'button';
              btnCancel.className = 'btn btn-light btn-sm border';
              btnCancel.innerText = 'Cancel';

              var btnInsert = document.createElement('button');
              btnInsert.type = 'button';
              btnInsert.className = 'btn btn-primary btn-sm';
              btnInsert.innerText = 'Insert';

              actionContainer.appendChild(btnCancel);
              actionContainer.appendChild(btnInsert);
              card.appendChild(actionContainer);

              selectionModal.appendChild(card);
              document.body.appendChild(selectionModal);

              tabEmbed.addEventListener('click', function() {
                  tabEmbed.className = 'btn btn-primary btn-sm flex-fill';
                  tabUpload.className = 'btn btn-outline-primary btn-sm flex-fill';
                  embedView.style.display = 'block';
                  uploadView.style.display = 'none';
              });

              tabUpload.addEventListener('click', function() {
                  tabEmbed.className = 'btn btn-outline-primary btn-sm flex-fill';
                  tabUpload.className = 'btn btn-primary btn-sm flex-fill';
                  embedView.style.display = 'none';
                  uploadView.style.display = 'block';
              });

              btnCancel.addEventListener('click', function() {
                  document.body.removeChild(selectionModal);
              });

              btnInsert.addEventListener('click', function() {
                  var range = quill.getSelection(true);

                  if (embedView.style.display !== 'none') {
                      var urlInput = embedView.querySelector('input');
                      var url = urlInput.value.trim();
                      if (url) {
                          if (url.includes('youtube.com/watch?v=')) {
                              url = url.replace('watch?v=', 'embed/');
                          } else if (url.includes('youtu.be/')) {
                              url = url.replace('youtu.be/', 'youtube.com/embed/');
                          }
                          quill.insertEmbed(range.index, 'video', url);
                          quill.setSelection(range.index + 1);
                          document.body.removeChild(selectionModal);
                      } else {
                          alert('Please enter a valid URL.');
                      }
                  } else {
                      var fileInput = uploadView.querySelector('input');
                      var file = fileInput.files[0];
                      if (file) {
                          btnInsert.disabled = true;
                          btnInsert.innerText = 'Uploading...';
                          
                          uploadMedia(file, function(url) {
                              quill.insertEmbed(range.index, 'video-tag', url);
                              quill.setSelection(range.index + 1);
                              document.body.removeChild(selectionModal);
                          }, function(err) {
                              alert('Video upload failed: ' + err);
                              btnInsert.disabled = false;
                              btnInsert.innerText = 'Insert';
                          });
                      } else {
                          alert('Please select a video file.');
                      }
                  }
              });
          }

          // General media uploader utility
          function uploadMedia(file, successCallback, errorCallback) {
              var formData = new FormData();
              formData.append('media', file);
              formData.append('csrf_token', '<?php echo $csrf_token; ?>');

              var xhr = new XMLHttpRequest();
              xhr.open('POST', 'blogs.php?action=upload_media', true);
              xhr.onload = function() {
                  if (xhr.status === 200) {
                      try {
                          var response = JSON.parse(xhr.responseText);
                          if (response.success && response.url) {
                              successCallback(response.url);
                          } else {
                              errorCallback(response.error || 'Unknown server error.');
                          }
                      } catch(e) {
                          errorCallback('Invalid JSON response from server.');
                      }
                  } else {
                      try {
                          var response = JSON.parse(xhr.responseText);
                          errorCallback(response.error || 'Server error: ' + xhr.status);
                      } catch(e) {
                          errorCallback('Server returned error status ' + xhr.status);
                      }
                  }
              };
              xhr.onerror = function() {
                  errorCallback('Network communication error.');
              };
              xhr.send(formData);
          }

          // HTML Source Toggle Handler
          var htmlMode = false;
          function htmlHandler() {
              var txtArea = document.getElementById('blog-content-html-textarea');
              var editorContainer = document.getElementById('blog-quill-editor');
              var toolbar = document.querySelector('.ql-toolbar');
              
              if (!txtArea) {
                  txtArea = document.createElement('textarea');
                  txtArea.id = 'blog-content-html-textarea';
                  txtArea.className = 'form-control';
                  txtArea.style.height = '320px';
                  txtArea.style.fontFamily = 'monospace';
                  txtArea.style.fontSize = '14px';
                  txtArea.style.display = 'none';
                  editorContainer.parentNode.insertBefore(txtArea, editorContainer.nextSibling);
              }

              if (!htmlMode) {
                  // Switch to HTML mode
                  txtArea.value = quill.root.innerHTML;
                  editorContainer.style.display = 'none';
                  txtArea.style.display = 'block';
                  txtArea.style.height = editorContainer.clientHeight + 'px';
                  
                  // Disable other toolbar buttons except HTML
                  var buttons = toolbar.querySelectorAll('button, span.ql-picker');
                  buttons.forEach(function(btn) {
                      if (!btn.classList.contains('ql-html')) {
                          btn.style.opacity = '0.3';
                          btn.style.pointerEvents = 'none';
                      }
                  });
                  
                  htmlMode = true;
              } else {
                  // Switch back to Rich Text mode
                  quill.root.innerHTML = txtArea.value;
                  txtArea.style.display = 'none';
                  editorContainer.style.display = 'block';
                  
                  // Re-enable toolbar buttons
                  var buttons = toolbar.querySelectorAll('button, span.ql-picker');
                  buttons.forEach(function(btn) {
                      btn.style.opacity = '1';
                      btn.style.pointerEvents = 'auto';
                  });
                  
                  htmlMode = false;
              }
          }
      });
    </script>
    <style>
      .ql-toolbar.ql-snow {
          border-radius: 8px 8px 0 0;
          background-color: var(--admin-bg);
      }
      .ql-container.ql-snow {
          border-radius: 0 0 8px 8px;
          font-family: var(--admin-font);
      }
      .ql-editor img, .ql-editor video, .ql-editor .ql-video {
          max-width: 100%;
          height: auto;
          border-radius: 8px;
          display: block;
          margin: 20px auto;
      }
      .ql-html:after {
          content: "</>";
          font-weight: bold;
          font-size: 13px;
          color: #444;
      }
      .ql-html {
          width: 32px !important;
          border: 1px solid #ccc !important;
          border-radius: 4px !important;
          margin-left: 5px !important;
          background: #f7f7f7 !important;
          display: inline-flex !important;
          align-items: center !important;
          justify-content: center !important;
          vertical-align: middle !important;
      }
      .ql-html:hover {
          background: #eee !important;
          color: var(--primary) !important;
      }
    </style>
<?php endif; ?>

<!-- Alerts -->
<?php if (!empty($alert_msg)): ?>
    <div class="alert alert-<?php echo $alert_type; ?> alert-dismissible fade show" role="alert" style="border-radius: 8px;">
        <i class="bi <?php echo $alert_type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'; ?> me-2"></i>
        <?php echo $alert_msg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- ==================================================
     ADD OR EDIT FORM LAYOUT
     ================================================== -->
<?php if ($action === 'add' || $action === 'edit'): ?>
    <div class="admin-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold m-0"><?php echo $action === 'add' ? 'Create New Article' : 'Modify Article Content'; ?></h5>
            <a href="blogs.php" class="btn btn-outline-dark btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to List</a>
        </div>
        
        <form action="blogs.php?action=<?php echo $action; ?><?php echo $action === 'edit' ? '&id=' . $blog_id : ''; ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            
            <div class="row">
                <!-- Title -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="blog-title">Article Title *</label>
                        <!-- triggers auto slug generation via admin.js -->
                        <input type="text" class="form-control form-control-custom" id="blog-title" name="title" placeholder="e.g. 5 Tips to secure student visas" value="<?php echo $action === 'edit' ? clean($blog_record['title']) : ''; ?>" required>
                    </div>
                </div>
                <!-- Slug -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="blog-slug">URL Slug *</label>
                        <input type="text" class="form-control form-control-custom" id="blog-slug" name="slug" placeholder="e.g. 5-tips-student-visas" value="<?php echo $action === 'edit' ? clean($blog_record['slug']) : ''; ?>" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Category -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="category_id">Blog Category</label>
                        <select name="category_id" id="category_id" class="form-select form-control-custom">
                            <option value="0">Uncategorized</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo ($action === 'edit' && $blog_record['category_id'] == $cat['id']) ? 'selected' : ''; ?>><?php echo clean($cat['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <!-- Status -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="status">Publication Status</label>
                        <select name="status" id="status" class="form-select form-control-custom">
                            <option value="Published" <?php echo ($action === 'edit' && $blog_record['status'] === 'Published') ? 'selected' : ''; ?>>Published</option>
                            <option value="Draft" <?php echo ($action === 'edit' && $blog_record['status'] === 'Draft') ? 'selected' : ''; ?>>Draft</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Content HTML Editor -->
            <div class="mb-4">
                <label for="blog-content" class="form-label small fw-semibold text-muted">Article Body Content *</label>
                <!-- Quill container -->
                <div id="blog-quill-editor" style="height: 320px;"><?php echo $action === 'edit' ? $blog_record['content'] : ''; ?></div>
                <!-- Hidden textarea to capture HTML on submit -->
                <textarea id="blog-content" name="content" class="d-none"><?php echo $action === 'edit' ? $blog_record['content'] : ''; ?></textarea>
            </div>

            <hr class="my-4" style="border-top: 1px solid var(--border-color); opacity: 1;">
            
            <h5 class="fw-bold mb-3"><i class="bi bi-search text-primary-color me-2"></i>SEO Meta Configuration</h5>
            
            <div class="row">
                <!-- Meta Title -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="meta_title">SEO Page Title</label>
                        <input type="text" class="form-control form-control-custom" id="meta_title" name="meta_title" placeholder="Leave empty to use main title" value="<?php echo $action === 'edit' ? clean($blog_record['meta_title']) : ''; ?>">
                    </div>
                </div>
                <!-- Tags -->
                <div class="col-md-6 mb-3">
                    <div class="form-group-custom">
                        <label for="tags">Keywords Tags (Comma-separated)</label>
                        <input type="text" class="form-control form-control-custom" id="tags" name="tags" placeholder="e.g. visa, travel, student" value="<?php echo $action === 'edit' ? clean($blog_record['tags']) : ''; ?>">
                    </div>
                </div>
            </div>

            <!-- Meta Description -->
            <div class="form-group-custom mb-4">
                <label for="meta_description">SEO Meta Description</label>
                <textarea class="form-control form-control-custom" id="meta_description" name="meta_description" rows="3" placeholder="Provide a brief summary of the article..."><?php echo $action === 'edit' ? clean($blog_record['meta_description']) : ''; ?></textarea>
            </div>

            <!-- Featured Image Upload -->
            <div class="mb-4">
                <label for="featured_image" class="form-label small fw-semibold text-muted">Featured Image Cover (PNG/JPG, max 50MB) *</label>
                <input class="form-control form-control-custom image-preview-trigger" type="file" id="featured_image" name="featured_image" accept=".png,.jpg,.jpeg" data-preview-id="blog-preview-img" <?php echo $action === 'add' ? 'required' : ''; ?>>
                <div class="mt-3">
                    <?php if ($action === 'edit' && !empty($blog_record['featured_image'])): ?>
                        <img id="blog-preview-img" src="<?php echo BASE_URL . clean($blog_record['featured_image']); ?>" class="img-thumbnail" style="max-height: 180px;" alt="Preview image">
                    <?php else: ?>
                        <img id="blog-preview-img" class="img-thumbnail d-none" style="max-height: 180px;" alt="Preview image">
                    <?php endif; ?>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary-custom py-3 text-white"><i class="bi bi-save-fill me-2"></i>Publish Article</button>
            </div>
        </form>
    </div>

<!-- ==================================================
     LISTING LAYOUT
     ================================================== -->
<?php else: ?>
    <!-- Top toolbar -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="text-muted small m-0">Write articles, travel guides, visa updates, and save drafts for review.</p>
        <a href="blogs.php?action=add" class="btn btn-primary-custom py-2 text-white"><i class="bi bi-plus-circle me-2"></i>Write Article</a>
    </div>

    <!-- Listing Table -->
    <div class="admin-table-card">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>Article Details</th>
                        <th>Category</th>
                        <th>Created Date</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($blogs_list)): ?>
                        <?php foreach ($blogs_list as $b): ?>
                            <tr>
                                <!-- Article details -->
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div style="width: 50px; height: 50px; overflow: hidden; border-radius: 6px;" class="me-3 border flex-shrink-0">
                                            <?php if (!empty($b['featured_image']) && file_exists(__DIR__ . '/../' . $b['featured_image'])): ?>
                                                <img src="<?php echo BASE_URL . clean($b['featured_image']); ?>" style="width:100%; height:100%; object-fit: cover;" alt="">
                                            <?php else: ?>
                                                <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=100&q=80" style="width:100%; height:100%; object-fit: cover;" alt="">
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <span class="fw-bold text-dark d-block mb-1"><?php echo clean($b['title']); ?></span>
                                            <code style="font-size: 0.75rem;">/blog/<?php echo clean($b['slug']); ?></code>
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- Category -->
                                <td class="fw-semibold"><?php echo !empty($b['category_name']) ? clean($b['category_name']) : '<span class="text-muted">Uncategorized</span>'; ?></td>
                                
                                <!-- Date -->
                                <td><i class="bi bi-calendar3 me-1"></i><?php echo date('M d, Y', strtotime($b['created_at'])); ?></td>
                                
                                <!-- Status -->
                                <td>
                                    <?php if ($b['status'] === 'Published'): ?>
                                        <span class="badge bg-success text-white px-2 py-1 rounded-pill">Published</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark px-2 py-1 rounded-pill">Draft</span>
                                    <?php endif; ?>
                                </td>
                                
                                <!-- Actions -->
                                <td class="text-end">
                                    <a href="blogs.php?action=edit&id=<?php echo $b['id']; ?>" class="btn btn-sm btn-light border me-1"><i class="bi bi-pencil"></i> Edit</a>
                                    <a href="blogs.php?action=delete&id=<?php echo $b['id']; ?>&csrf=<?php echo $csrf_token; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this article?');"><i class="bi bi-trash"></i> Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No blog articles published yet. Click 'Write Article' to begin.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
