<?php $__env->startSection('title', 'Update Brand'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
  <div class="card-body">
    <form action="<?php echo e(route('backend.admin.brands.update',$brand->id)); ?>" method="post" class="accountForm"
      enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <?php echo method_field('PUT'); ?>
      <div class="card-body">
        <div class="row">
          <div class="mb-3 col-md-6">
            <label for="title" class="form-label">
              Name
              <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" placeholder="Enter title" name="name"
              value="<?php echo e(old('name', $brand->name)); ?>" required>
          </div>
          <div class="mb-3 col-md-6">
            <label for="category_id" class="form-label">
              Category
            </label>
            <select class="form-control" name="category_id" id="category_id">
              <option value="">-- Select Category --</option>
              <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($category->id); ?>" <?php echo e(old('category_id', $brand->category_id) == $category->id ? 'selected' : ''); ?>><?php echo e($category->name); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </select>
          </div>
          <div class="mb-3 col-md-6">
            <label for="generic_name" class="form-label">Generic Name</label>
            <input type="text" class="form-control" placeholder="Enter generic name" name="generic_name" value="<?php echo e(old('generic_name', $brand->generic_name)); ?>">
          </div>
          <div class="mb-3 col-md-6">
            <label for="supplier_name" class="form-label">Supplier / Manufacturer</label>
            <input type="text" class="form-control" placeholder="Enter supplier name" name="supplier_name" value="<?php echo e(old('supplier_name', $brand->supplier_name)); ?>">
          </div>
          <div class="mb-3 col-md-6">
            <label for="type" class="form-label">Type</label>
            <select class="form-control" name="type" id="type">
              <option value="">-- Select Type --</option>
              <option value="OTC" <?php echo e(old('type', $brand->type) == 'OTC' ? 'selected' : ''); ?>>OTC (Over-the-Counter)</option>
              <option value="Rx" <?php echo e(old('type', $brand->type) == 'Rx' ? 'selected' : ''); ?>>Rx (Prescription)</option>
              <option value="OTC/Rx" <?php echo e(old('type', $brand->type) == 'OTC/Rx' ? 'selected' : ''); ?>>OTC/Rx</option>
            </select>
          </div>
          <div class="mb-3 col-md-6">
            <label for="suitable_age" class="form-label">Suitable Age</label>
            <select class="form-control" name="suitable_age" id="suitable_age">
              <option value="">-- Select Age Group --</option>
              <option value="Adult" <?php echo e(old('suitable_age', $brand->suitable_age) == 'Adult' ? 'selected' : ''); ?>>Adult</option>
              <option value="Pediatric" <?php echo e(old('suitable_age', $brand->suitable_age) == 'Pediatric' ? 'selected' : ''); ?>>Pediatric (Kids/Toddler)</option>
              <option value="All Ages" <?php echo e(old('suitable_age', $brand->suitable_age) == 'All Ages' ? 'selected' : ''); ?>>All Ages</option>
            </select>
          </div>
          <div class="mb-3 col-md-6">
            <label for="unit" class="form-label">Unit</label>
            <input type="text" class="form-control" placeholder="e.g. Tablet, Syrup, Capsule" name="unit" value="<?php echo e(old('unit', $brand->unit)); ?>">
          </div>
          <div class="mb-3 col-md-6">
            <label for="thumbnailInput" class="form-label">
              Image
            </label>
            <div class="image-upload-container" id="imageUploadContainer">
              <input type="file" class="form-control" name="brand_image" id="thumbnailInput" accept="image/*" style="display: none;">
              <div class="thumb-preview" id="thumbPreviewContainer">
                <img src="<?php echo e(asset('storage/' . $brand->image)); ?>" alt="Thumbnail Preview"
                  class="img-thumbnail" id="thumbnailPreview" onerror="this.onerror=null; this.src='<?php echo e(asset('assets/images/no-image.png')); ?>'">
                <div class="upload-text d-none">
                  <i class="fas fa-plus-circle"></i>
                  <span>Upload Image</span>
                </div>
              </div>
            </div>
          </div>

          <div class="mb-3 col-md-12">
            <label for="description" class="form-label">
              Description
            </label>
            <textarea class="form-control" placeholder="Enter description" name="description"><?php echo e(old('description',$brand->description)); ?></textarea>
          </div>
          <div class="mb-3 col-md-12">
            <div class="form-switch px-4">
              <input type="hidden" name="status" value="0">
              <input class="form-check-input" type="checkbox" name="status" id="active"
                value="1" <?php if($brand->status==1): ?> checked <?php endif; ?>>
              <label class="form-check-label" for="active">
                Active
              </label>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <button type="submit" class="btn bg-gradient-primary">Update</button>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
<script src="<?php echo e(asset('js/image-field.js')); ?>"></script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\brands\edit.blade.php ENDPATH**/ ?>