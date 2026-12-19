@csrf
<div class="row g-3">
  <div class="col-md-6"><label class="form-label" for="name">Product name</label><input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $product->name) }}" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
  <div class="col-md-6"><label class="form-label" for="category">Category</label><select class="form-select" id="category" name="category" required>@foreach (['Boxes','Cake Bases','Bags','Packaging','Custom Printing'] as $category)<option value="{{ $category }}" @selected(old('category', $product->category) === $category)>{{ $category }}</option>@endforeach</select></div>
  <div class="col-12"><label class="form-label" for="description">Description</label><textarea class="form-control" id="description" name="description" rows="3" required>{{ old('description', $product->description) }}</textarea></div>
  <div class="col-md-6"><label class="form-label" for="image">Image path (relative to frontend folder)</label><input class="form-control" id="image" name="image" value="{{ old('image', $product->image ?: 'images/product-placeholder.svg') }}" placeholder="images/product-placeholder.svg"></div>
  <div class="col-md-6"><label class="form-label" for="sizes">Sizes</label><input class="form-control" id="sizes" name="sizes" value="{{ old('sizes', $product->sizes) }}"></div>
  <div class="col-md-6"><label class="form-label" for="material">Material</label><input class="form-control" id="material" name="material" value="{{ old('material', $product->material) }}"></div>
  <div class="col-md-6"><label class="form-label" for="printing">Printing options</label><input class="form-control" id="printing" name="printing" value="{{ old('printing', $product->printing) }}"></div>
  <div class="col-md-6"><label class="form-label" for="moq">Minimum order quantity</label><input class="form-control" id="moq" name="moq" value="{{ old('moq', $product->moq) }}"></div>
  <div class="col-md-6"><label class="form-label" for="sort_order">Display order</label><input type="number" min="0" class="form-control" id="sort_order" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 0) }}"></div>
  <div class="col-12"><label class="form-label" for="info">Additional information</label><textarea class="form-control" id="info" name="info" rows="2">{{ old('info', $product->info) }}</textarea></div>
  <div class="col-12"><div class="form-check"><input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" @checked(old('is_active', $product->exists ? $product->is_active : true))><label class="form-check-label" for="is_active">Show this product on the customer website</label></div></div>
</div>
<div class="d-flex gap-2 mt-4"><button class="btn btn-primary">Save product</button><a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
