<?php
// Landlord listing form
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Add Listing - RoomFinders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-4">
  <a href="/" class="btn btn-link">← Back</a>
  <h1 class="h4 mb-3">Add a room or backyard listing</h1>

  <form method="post" action="save-listing.php" enctype="multipart/form-data" novalidate>
    <div class="mb-3">
      <label class="form-label">Full name <span class="text-danger">*</span></label>
      <input name="landlord_name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Phone number <span class="text-danger">*</span></label>
      <input name="phone" class="form-control" required>
    </div>
    <div class="row">
      <div class="mb-3 col-12 col-md-6">
        <label class="form-label">Township <span class="text-danger">*</span></label>
        <input name="township" class="form-control" required>
      </div>
      <div class="mb-3 col-12 col-md-6">
        <label class="form-label">Section</label>
        <input name="section" class="form-control">
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Room type <span class="text-danger">*</span></label>
      <select name="room_type" class="form-select" required>
        <option value="Room">Room</option>
        <option value="Backyard">Backyard</option>
        <option value="Shared">Shared</option>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Monthly price (ZAR) <span class="text-danger">*</span></label>
      <input name="price" type="number" min="0" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" rows="4" class="form-control"></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Photos (up to 5)</label>
      <input name="photos[]" type="file" accept="image/*" multiple class="form-control" onchange="handleFiles(this.files)">
      <small class="form-text text-muted">Max 5 images. Each image max ~5MB.</small>
      <div id="preview" class="mt-2 d-flex flex-wrap"></div>
    </div>

    <button class="btn btn-primary">Submit</button>
  </form>
</div>
<script>
// Minimal JS to show small previews and limit images to 5
function handleFiles(files) {
  const preview = document.getElementById('preview');
  preview.innerHTML = '';
  if (files.length > 5) {
    alert('Please select up to 5 images');
    return;
  }
  Array.from(files).forEach(f => {
    if (!f.type.startsWith('image/')) return;
    const img = document.createElement('img');
    img.style.width = '100px';
    img.style.height = '80px';
    img.style.objectFit = 'cover';
    img.style.marginRight = '6px';
    img.src = URL.createObjectURL(f);
    preview.appendChild(img);
  });
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
