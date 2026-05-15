@extends('layouts.main')

@section('title')
    {{ __('Update Advertisements') }}
@endsection

@section('page-title')
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h4>@yield('title')</h4>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first"></div>
        </div>
    </div>
@endsection
@section('content')
    <section class="section">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('advertisement.update', $item->id) }}" class="edit-form" data-parsley-validate data-pre-submit-function="validateAdvertisementUpdateForm" data-success-function="handleAdvertisementSuccess" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" value="{{ $item->id }}">

                    <ul class="nav nav-tabs" id="editItemTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" id="listing-tab" data-bs-toggle="tab" href="#listing" role="tab" aria-controls="listing" aria-selected="true">{{ __('Listing Details') }}</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="custom-tab" data-bs-toggle="tab" href="#custom" role="tab" aria-controls="custom" aria-selected="false">{{ __('Extra Details') }}</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="images-tab" data-bs-toggle="tab" href="#images" role="tab" aria-controls="images" aria-selected="false">{{ __('Product Images') }}</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="address-tab" data-bs-toggle="tab" href="#address" role="tab" aria-controls="address" aria-selected="false">{{ __('Address') }}</a>
                        </li>
                    </ul>

                    <div class="tab-content pt-3" id="editItemTabContent">
                        {{-- Listing Details --}}
                        <div class="tab-pane fade show active" id="listing" role="tabpanel" aria-labelledby="listing-tab">
                            <div class="row mb-3">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <label class="form-label mb-1">{{ __('Selected category') }}</label>
                                            <div class="text-primary">
                                                @if ($item->category)
                                                    {{ $item->category->name }}
                                                @else
                                                    {{ __('No category selected') }}
                                                @endif
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <label class="me-2 mb-0">{{ __('Select Language') }}:</label>
                                            <select class="form-control form-control-sm" id="details-language-selector" style="width: 200px;">
                                                @foreach ($languages as $lang)
                                                    <option value="{{ $lang->id }}" data-code="{{ $lang->code }}" {{ $lang->id == $defaultLanguage->id ? 'selected' : '' }}>
                                                        {{ $lang->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Translatable Fields - Title and Description Only --}}
                            <div class="row">
                                {{-- Default Language Fields - Always Visible --}}
                                <div class="col-12 language-fields default-language-fields" data-language-id="{{ $defaultLanguage->id }}">
                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <label>{{ __('Title') }} <span class="text-danger">*</span></label>
                                            <input type="text" name="name" id="name-input" value="{{ $item->name }}"
                                                class="form-control" required placeholder="{{ __('Enter title') }}">
                                </div>

                                        <div class="col-12 mb-3">
                                            <label>{{ __('Description') }} <span class="text-danger">*</span></label>
                                            <textarea name="description" id="description-input" class="form-control" rows="5" required placeholder="{{ __('Enter description') }}">{{ $item->description }}</textarea>
                                </div>
                                    </div>
                                </div>

                                {{-- Other Language Fields - Only Name and Description --}}
                                @foreach ($languages as $lang)
                                    @if ($lang->id != $defaultLanguage->id)
                                        @php
                                            $translation = $translations->get($lang->id);
                                        @endphp
                                        <div class="col-12 language-fields other-language-fields" data-language-id="{{ $lang->id }}" style="display: none;">
                                            <div class="row">
                                                <div class="col-12 mb-3">
                                                    <label>{{ __('Title') }}</label>
                                                    <input type="text" name="translations[{{ $lang->id }}][name]" 
                                                        class="form-control translation-name" 
                                                        value="{{ $translation->name ?? '' }}"
                                                        data-lang-id="{{ $lang->id }}"
                                                        placeholder="{{ __('Enter title') }}">
                                                </div>

                                                <div class="col-12 mb-3">
                                                    <label>{{ __('Description') }}</label>
                                                    <textarea name="translations[{{ $lang->id }}][description]" 
                                                        class="form-control translation-description" 
                                                        data-lang-id="{{ $lang->id }}" rows="5"
                                                        placeholder="{{ __('Enter description') }}">{{ $translation->description ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>

                            {{-- Non-Translatable Fields - Always Visible --}}
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label>{{ __('Category') }}</label>
                                    <select name="category_id" class="form-control" id="category-select">
                                        @if ($item->category)
                                            <option value="{{ $item->category->id }}" selected>{{ $item->category->name }}
                                            </option>
                                        @else
                                            <option value="">{{ __('Select Category') }}</option>
                                        @endif
                                    </select>

                                    <button type="button" class="btn btn-primary mt-2" data-bs-toggle="modal"
                                        data-bs-target="#subcategory-modal">
                                        {{ __('Change') }}
                                    </button>
                                </div>
                                <div class="col-12 mb-3">
                                    <label>{{ __('Currency') }}</label>
                                    <select class="form-control select2" id="currency" name="currency_id">
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency->id }}"
                                                {{ $item->currency_id == $currency->id ? 'selected' : '' }}>
                                                {{ $currency->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                @php
                                    $isJobCategory = $item->category && $item->category->is_job_category;
                                    $isPriceOptional = $item->category && $item->category->price_optional;
                                @endphp

                                <div class="col-12 mb-3" id="price-field"
                                    style="{{ $isJobCategory ? 'display: none;' : '' }}">
                                    <label id="price-label">{{ __('Price') }}{!! !$isPriceOptional ? ' <span class="text-danger">*</span>' : '' !!}</label>
                                    <input type="number" name="price" id="price-input" value="{{ $item->price }}" class="form-control"
                                        {{ !$isPriceOptional ? 'required' : '' }} placeholder="{{ __('Enter price') }}">
                                </div>

                                <div class="col-12 mb-3" id="salary-fields"
                                    style="{{ $isJobCategory ? '' : 'display: none;' }}">
                                    <div class="row">
                                        <div class="col-12 mb-2">
                                    <label id="min-salary-label">{{ __('Min Salary') }}{!! !$isPriceOptional ? ' <span class="text-danger">*</span>' : '' !!}</label>
                                    <input type="number" name="min_salary" id="min-salary-input"
                                                value="{{ old('min_salary', $item->min_salary ?? '') }}" class="form-control"
                                                {{ !$isPriceOptional ? 'required' : '' }} placeholder="{{ __('Enter minimum salary') }}">
                                        </div>
                                        <div class="col-12">
                                    <label id="max-salary-label">{{ __('Max Salary') }}{!! !$isPriceOptional ? ' <span class="text-danger">*</span>' : '' !!}</label>
                                    <input type="number" name="max_salary" id="max-salary-input"
                                        value="{{ old('max_salary', $item->max_salary ?? '') }}" class="form-control"
                                                {{ !$isPriceOptional ? 'required' : '' }} placeholder="{{ __('Enter maximum salary') }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mb-3">
                                    <label>{{ __('Phone Number') }}</label>
                                    <input type="tel" name="contact" id="contact-input"
                                        value="{{ $item->contact }}" class="form-control"
                                        placeholder="{{ __('Enter phone number') }}">
                                    <input type="hidden" name="country_code" id="country-code-input" value="{{ $item->country_code ?? '' }}">
                                    <input type="hidden" name="region_code" id="region-code-input" value="{{ $item->region_code ?? '' }}">
                                </div>

                                <div class="col-12 mb-3">
                                    <label>{{ __('Video Link') }}</label>
                                    <input type="text" name="video_link" id="video_link" class="form-control"
                                        value="{{ old('video_link', $item->video_link ?? '') }}"
                                        placeholder="{{ __('Enter video URL (e.g., https://www.youtube.com/watch?v=...)') }}">
                                </div>

                                <div class="col-12 mb-3">
                                    <label>{{ __('Slug') }}</label>
                                    <input type="text" name="slug" value="{{ $item->slug }}" class="form-control"
                                        placeholder="{{ __('Enter slug (optional)') }}">
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-between">
                            <div></div>
                            <button type="button" class="btn btn-primary btn-next-tab" data-next-tab="custom-or-images">{{ __('Next') }}</button>
                        </div>
                        </div>

                        {{-- Extra Details - Custom Fields --}}
                        <div class="tab-pane fade" id="custom" role="tabpanel" aria-labelledby="custom-tab">
                            <div class="row mb-3">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">{{ __('Extra Details') }}</h5>
                                        <div class="d-flex align-items-center">
                                            <label class="me-2 mb-0">{{ __('Select Language') }}:</label>
                                            <select class="form-control form-control-sm" id="custom-fields-language-selector" style="width: 200px;">
                                                @foreach ($languages as $lang)
                                                    <option value="{{ $lang->id }}" data-code="{{ $lang->code }}" {{ $lang->id == $defaultLanguage->id ? 'selected' : '' }}>
                                                        {{ $lang->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                {{-- Default Language Custom Fields --}}
                                <div class="col-12 custom-fields-language-section" data-language-id="{{ $defaultLanguage->id }}">
                            <div class="row">
                                @forelse($custom_fields as $field)
                                    <div class="col-md-6 mb-3">
                                        <label>{{ $field->name }} @if ($field->required)
                                                <span class="text-danger">*</span>
                                            @endif
                                        </label>

                                        @php
                                            $isRequired = $field->required ? 'required' : '';
                                        @endphp

                                        @if ($field->type === 'textbox')
                                            <input type="text" name="custom_fields[{{ $field->id }}]"
                                                class="form-control custom-field-input" value="{{ $field->value ?? '' }}"
                                                {{ $isRequired }}>
                                        @elseif($field->type === 'number')
                                            <input type="number" name="custom_fields[{{ $field->id }}]"
                                                class="form-control custom-field-input" value="{{ $field->value ?? '' }}"
                                                {{ $isRequired }}>
                                        @elseif($field->type === 'fileinput')
                                            @php
                                                $fileUrl = is_array($field->value) ? ($field->value[0] ?? '') : ($field->value ?? '');
                                                $fileExtension = $fileUrl ? strtolower(pathinfo(parse_url($fileUrl, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION)) : '';
                                                $isImage = in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']);
                                            @endphp
                                            @if (!empty($fileUrl))
                                                <div class="mb-2 p-2 border rounded d-flex align-items-center gap-2">
                                                    @if ($isImage)
                                                        <img src="{{ $fileUrl }}" alt="{{ $field->name }}" width="80" height="80" style="object-fit: cover; border-radius: 4px;">
                                                    @else
                                                        <i class="fas fa-file-alt fa-2x text-secondary"></i>
                                                    @endif
                                                    <a href="{{ $fileUrl }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i> {{ __('View File') }}
                                                    </a>
                                                </div>
                                            @endif
                                            <input type="file" name="custom_field_files[{{ $field->id }}]"
                                                class="form-control custom-field-input" {{ !empty($fileUrl) ? '' : $isRequired }}>
                                        @elseif($field->type === 'dropdown' || $field->type === 'radio')
                                            @php $options = is_array($field->values) ? $field->values : json_decode($field->values, true); @endphp
                                            <select name="custom_fields[{{ $field->id }}]" class="form-select custom-field-input"
                                                {{ $isRequired }}>
                                                <option value="">{{ __('Select') }}</option>
                                                @foreach ($options as $option)
                                                    <option value="{{ $option }}"
                                                        {{ $field->value == $option ? 'selected' : '' }}>
                                                        {{ $option }}</option>
                                                @endforeach
                                            </select>
                                        @elseif($field->type === 'checkbox')
                                            @php $options = is_array($field->values) ? $field->values : json_decode($field->values, true); @endphp
                                            @foreach ($options as $option)
                                                <div class="form-check">
                                                    <input class="form-check-input custom-field-checkbox" type="checkbox"
                                                        name="custom_fields[{{ $field->id }}][]"
                                                        value="{{ $option }}"
                                                        {{ is_array($field->value) && in_array($option, $field->value) ? 'checked' : '' }}
                                                        {{ $isRequired }}>
                                                    <label class="form-check-label">{{ $option }}</label>
                                                </div>
                                            @endforeach
                                        @endif

                                    </div>
                                @empty
                                    <div class="col-12"><p class="text-muted">{{ __('No custom fields for this category.') }}</p></div>
                                @endforelse
                            </div>
                        </div>

                                {{-- Other Language Custom Fields - Only show translatable textbox fields --}}
                                @foreach ($languages as $lang)
                                    @if ($lang->id != $defaultLanguage->id)
                                        <div class="col-12 custom-fields-language-section" data-language-id="{{ $lang->id }}" style="display: none;">
                            <div class="row">
                                            @php
                                                // Get all textbox type custom fields for other languages (regardless of whether they have translations)
                                                $translatableFields = $custom_fields->filter(function($field) {
                                                    return $field->type === 'textbox';
                                                });
                                            @endphp
                                            @forelse($translatableFields as $field)
                                                @php
                                                    $translation = $field->translations->firstWhere('language_id', $lang->id);
                                                    $fieldName = $translation ? $translation->name : $field->name;
                                                    $isRequired = $field->required ? 'required' : '';
                                                    // Get translated value from ItemCustomFieldValue
                                                    $translatedValue = $field->translated_values[$lang->id] ?? '';
                                                @endphp
                                                <div class="col-md-6 mb-3">
                                                    <label>{{ $fieldName }} @if ($field->required)
                                                            <span class="text-danger">*</span>
                                                        @endif
                                                    </label>
                                                    <input type="text" name="custom_field_translations[{{ $lang->id }}][{{ $field->id }}]"
                                                        class="form-control" value="{{ is_array($translatedValue) ? ($translatedValue[0] ?? '') : $translatedValue }}">
                                </div>
                                            @empty
                                                <p class="text-muted">{{ __('No translatable custom fields for this language.') }}</p>
                                            @endforelse
                                        </div>
                                        </div>
                                    @endif
                                    @endforeach
                                </div>

                            <div class="mt-4 d-flex justify-content-between">
                                <button type="button" class="btn btn-primary btn-prev-tab" data-prev-tab="listing">{{ __('Previous') }}</button>
                                <button type="button" class="btn btn-primary btn-next-tab" data-next-tab="images">{{ __('Next') }}</button>
                                </div>
                            </div>

                        {{-- Product Images --}}
                        <div class="tab-pane fade" id="images" role="tabpanel" aria-labelledby="images-tab">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">
                                        {{ __('Main picture') }}
                                        <i class="fas fa-info-circle" data-bs-toggle="tooltip" title="{{ __('Upload the main image for your advertisement') }}"></i>
                                    </label>
                                    @if ($item->image)
                                        <div class="mb-2">
                                            <img src="{{ $item->image }}" alt="Current image" width="80" class="mb-2">
                        </div>
                                    @endif
                                    <div class="upload-area" id="main-image-upload" 
                                         style="border: 2px dashed #ddd; border-radius: 8px; padding: 40px; text-align: center; background: #f9f9f9; cursor: pointer; min-height: 200px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                                        <i class="fas fa-cloud-upload-alt" style="font-size: 48px; color: #20c997; margin-bottom: 15px;"></i>
                                        <p class="mb-2" style="color: #666;">{{ __('Drag & Drop your files') }}</p>
                                        <p class="mb-3" style="color: #999;">{{ __('or') }}</p>
                                        <button type="button" class="btn btn-primary" id="main-image-btn" style="background: #20c997; border: none;">
                                            <i class="fas fa-upload me-2"></i>{{ __('Upload') }}
                                        </button>
                                        <input type="file" name="image" id="image-input" class="d-none" accept="image/png,image/jpeg,image/jpg">
                                        <div id="main-image-preview" class="mt-3" style="display: none;">
                                            <img id="main-image-preview-img" src="" alt="Preview" style="max-width: 100%; max-height: 150px; border-radius: 5px;">
                                            <button type="button" class="btn btn-sm btn-danger mt-2" id="remove-main-image">
                                                <i class="fas fa-times me-1"></i>{{ __('Remove') }}
                                            </button>
                                </div>
                                </div>
                            </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-label">
                                        {{ __('Other picture') }}
                                        <i class="fas fa-info-circle" data-bs-toggle="tooltip" title="{{ __('Upload additional images for your advertisement') }}"></i>
                                    </label>
                                    @if ($item->gallery_images && $item->gallery_images->count() > 0)
                                        <div class="mb-3">
                                    @foreach ($item->gallery_images as $img)
                                                <div class="mb-2 d-inline-block me-2 position-relative">
                                                    <img src="{{ $img->image }}" width="80" class="img-thumbnail">
                                                    <input type="checkbox" name="delete_item_image_id[]" value="{{ $img->id }}" class="position-absolute" style="top: 5px; right: 5px;"> 
                                                    <small class="d-block text-center">Remove</small>
                        </div>
                                            @endforeach
                                    </div>
                                    @endif
                                    <div class="upload-area" id="gallery-images-upload" 
                                         style="border: 2px dashed #ddd; border-radius: 8px; padding: 40px; text-align: center; background: #f9f9f9; cursor: pointer; min-height: 200px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                                        <i class="fas fa-cloud-upload-alt" style="font-size: 48px; color: #20c997; margin-bottom: 15px;"></i>
                                        <p class="mb-2" style="color: #666;">{{ __('Drag & Drop your files') }}</p>
                                        <p class="mb-3" style="color: #999;">{{ __('or') }}</p>
                                        <button type="button" class="btn btn-primary" id="gallery-images-btn" style="background: #20c997; border: none;">
                                            <i class="fas fa-upload me-2"></i>{{ __('Upload') }}
                                        </button>
                                        <input type="file" name="gallery_images[]" id="gallery-images-input" class="d-none" multiple accept="image/png,image/jpeg,image/jpg">
                                        <div id="gallery-images-preview" class="mt-3 row"></div>
                                    </div>
                                </div>
                                    </div>

                            <div class="mt-4 d-flex justify-content-between">
                                <button type="button" class="btn btn-primary btn-prev-tab" data-prev-tab="custom-or-images">{{ __('Previous') }}</button>
                                <button type="button" class="btn btn-primary btn-next-tab" data-next-tab="address">{{ __('Next') }}</button>
                            </div>
                                    </div>

                        {{-- Address --}}
                        <div class="tab-pane fade" id="address" role="tabpanel" aria-labelledby="address-tab">
                            <div class="card">
                                <div class="card-body">
                                    <label class="form-label mb-3">{{ __('Map Address') }}</label>
                                    
                                    <!-- Search and Locate Bar -->
                                    <div class="d-flex gap-2 mb-3">
                                        <div class="flex-grow-1 position-relative">
                                            <i class="fas fa-search position-absolute" style="left: 15px; top: 50%; transform: translateY(-50%); color: #999; z-index: 10;"></i>
                                            <input type="text" id="location-search" class="form-control ps-5" 
                                                   placeholder="{{ __('Select Location') }}" 
                                                   style="border-radius: 5px;">
                                            <div id="search-results" class="position-absolute w-100 bg-white border rounded mt-1" 
                                                 style="display: none; max-height: 200px; overflow-y: auto; z-index: 1000; box-shadow: 0 2px 8px rgba(0,0,0,0.1);"></div>
                                    </div>
                                        <button type="button" class="btn btn-primary" id="locate-me-btn" 
                                                style="background: #20c997; border: none; white-space: nowrap;">
                                            <i class="fas fa-crosshairs me-2"></i>{{ __('Locate me') }}
                                        </button>
                                </div>

                                    <div id="map"
                                        style="height: 500px; border: 1px solid #ddd; border-radius: 5px; margin-bottom: 20px;"></div>

                                    <!-- Selected Address Display -->
                                    <div id="selected-address-display" class="card mb-3" style="display: none;">
                                        <div class="card-body">
                                            <div class="d-flex align-items-start">
                                                <i class="fas fa-map-marker-alt text-primary me-3 mt-1" style="font-size: 24px;"></i>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-1">{{ __('Address') }}</h6>
                                                    <p class="mb-0 text-muted" id="selected-address-text"></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                                    <!-- Hidden inputs for form submission -->
                                    <input type="hidden" id="latitude-input" name="latitude" value="{{ $item->latitude ?? '' }}" />
                                    <input type="hidden" id="longitude-input" name="longitude" value="{{ $item->longitude ?? '' }}" />
                                    <input type="hidden" name="country_input" id="country-input" value="{{ $item->country ?? '' }}">
                                    <input type="hidden" name="state_input" id="state-input" value="{{ $item->state ?? '' }}">
                                    <input type="hidden" name="city_input" id="city-input" value="{{ $item->city ?? '' }}">
                                    <input type="hidden" name="address" id="address-hidden" value="{{ $item->address ?? '' }}">
                    </div>
                            </div>

                            <hr class="my-4">

                            <div class="row">
                                <div class="col-12">
                            <div class="form-group">
                                        <label for="admin_edit_reason">{{ __('Reason for Admin Edit') }} <span class="text-danger">*</span></label>
                                <textarea name="admin_edit_reason" id="admin_edit_reason" class="form-control" rows="3" required></textarea>

                                @error('admin_edit_reason')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                            <div class="mt-4 d-flex justify-content-between">
                                <button type="button" class="btn btn-primary btn-prev-tab" data-prev-tab="images">{{ __('Previous') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('Update Item') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
                
                <script>
                    // URL validation helper
                    function isValidUrl(string) {
                        if (!string || !string.trim()) return true; // Empty is valid (nullable)
                        try {
                            const url = new URL(string);
                            return url.protocol === 'http:' || url.protocol === 'https:';
                        } catch (_) {
                            return false;
                        }
                    }
                    
                    // Validate video link format on input
                    $(document).ready(function() {
                        const $videoLink = $('#video_link');
                        
                        if ($videoLink.length) {
                            // Validate on blur
                            $videoLink.on('blur', function() {
                                const videoLink = $(this).val().trim();
                                if (videoLink && !isValidUrl(videoLink)) {
                                    $(this).addClass('is-invalid');
                                    $(this)[0].setCustomValidity('{{ __('Please enter a valid URL (e.g., https://www.youtube.com/watch?v=...)') }}');
                                } else {
                                    $(this).removeClass('is-invalid');
                                    $(this)[0].setCustomValidity('');
                                }
                            });
                            
                            // Clear validation on input
                            $videoLink.on('input', function() {
                                if ($(this).hasClass('is-invalid')) {
                                    const videoLink = $(this).val().trim();
                                    if (!videoLink || isValidUrl(videoLink)) {
                                        $(this).removeClass('is-invalid');
                                        $(this)[0].setCustomValidity('');
                                    }
                                }
                            });
                            
                            // Validate before form submit
                            $('form').on('submit', function(e) {
                                const videoLink = $videoLink.val().trim();
                                if (videoLink && !isValidUrl(videoLink)) {
                                    e.preventDefault();
                                    $videoLink.addClass('is-invalid').focus();
                                    $('[href="#images"]').tab('show');
                                    alert('{{ __('Please enter a valid video URL or leave it empty.') }}');
                                    return false;
                                }
                            });
                        }
                    });
                </script>
            </div>
        </div>
        </div>
        <div class="modal fade" id="subcategory-modal" tabindex="-1" role="dialog"
            aria-labelledby="subcategory-modal-label" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="subcategory-modal-label">{{ __('Select Category or Subcategory') }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="current-category mb-3">
                            <label>{{ __('Current Category:') }}</label>
                            @if ($item->category)
                                <input type="text" class="form-control" value="{{ $item->category->name }}" readonly>
                            @else
                                <input type="text" class="form-control" value="Select Category" readonly>
                            @endif
                        </div>
                        <div class="categories-list">
                            @include('items.treeview', [
                                'categories' => $categories,
                                'selected_category' => $item->category?->id ?? '',
                            ])
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">{{ __('Close') }}</button>
                        <button type="button" class="btn btn-primary"
                            id="save-subcategory">{{ __('Save changes') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('script')
    <!-- intl-tel-input CSS -->
    <link rel="stylesheet" href="{{ asset('assets/extensions/intl-tel-input/css/intlTelInput.css') }}">
    <!-- intl-tel-input JS -->
    <script src="{{ asset('assets/extensions/intl-tel-input/js/intlTelInput.min.js') }}"></script>
    
    <style>
        /* Ensure phone input field displays correctly */
        #contact-input {
            width: 100% !important;
        }
        .iti {
            width: 100%;
        }
        .iti__flag-container {
            z-index: 2;
        }
        .iti__selected-flag {
            z-index: 3;
        }
        /* Ensure inactive tabs don't take up space */
        .tab-pane:not(.show):not(.active) {
            display: none !important;
        }
        /* Ensure active tabs are visible */
        .tab-pane.active.show {
            display: block !important;
        }
        .tab-pane.fade {
            transition: opacity 0.15s linear;
        }
        .tab-pane.fade:not(.show) {
            opacity: 0;
        }
        .tab-pane.fade.show {
            opacity: 1;
        }
        /* Ensure tab content is properly contained */
        #editItemTabContent {
            min-height: 200px;
        }
        /* Ensure navigation buttons are always visible in active tabs */
        .tab-pane.active .btn-next-tab,
        .tab-pane.active .btn-prev-tab {
            display: inline-block !important;
        }
    </style>
    
    <script>
        $(document).ready(function() {
            // Languages array for JavaScript
            const languages = @json($languages);
            const defaultLanguageId = {{ $defaultLanguage->id }};
            
            // Language switching for Details tab - only show/hide translatable fields (name and description)
            $('#details-language-selector').on('change', function() {
                const selectedLangId = $(this).val();
                const defaultLangId = {{ $defaultLanguage->id }};
                
                // Hide all other language fields (non-default)
                $('#listing .other-language-fields').hide();
                
                // If default language is selected, show default fields
                if (selectedLangId == defaultLangId) {
                    $('#listing .default-language-fields').show();
                } else {
                    // Hide default language fields (only the translatable ones)
                    $('#listing .default-language-fields').hide();
                    // Show selected language fields (only name and description)
                    $(`#listing .other-language-fields[data-language-id="${selectedLangId}"]`).show();
                }
                
                // Ensure non-translatable fields are always visible
                // They are in a separate div outside language-fields containers, so they should remain visible
            });

            // Initialize: Show default language fields (name and description only)
            const defaultLangId = {{ $defaultLanguage->id }};
            $('#listing .default-language-fields').show();
            $('#listing .other-language-fields').hide();
            
            // Initialize country code selector for phone number
            let phoneInputInitialized = false;
            let phoneIti = null;

            function initPhoneInput() {
                const phoneInput = document.getElementById('contact-input');
                if (!phoneInput || phoneInputInitialized) {
                    return;
                }

                // Check if intlTelInput is already initialized on this input
                if (phoneInput.classList.contains('iti-mobile') || phoneInput.closest('.iti')) {
                    phoneInputInitialized = true;
                    return;
                }

                // Wait for intlTelInput library to load
                if (typeof window.intlTelInput === 'undefined') {
                    setTimeout(initPhoneInput, 100);
                    return;
                }

                @php
                    $itemRegionCode = !empty($item->region_code) ? strtolower($item->region_code) : 'auto';
                @endphp

                try {
                    const iti = window.intlTelInput(phoneInput, {
                        initialCountry: "{{ $itemRegionCode }}",
                        preferredCountries: ['us', 'gb', 'in', 'ca', 'au'],
                        separateDialCode: true,
                        utilsScript: "{{ asset('assets/extensions/intl-tel-input/js/utils.js') }}"
                    });

                    phoneIti = iti;
                    phoneInputInitialized = true;

                    // Strip dial code from a raw value string based on selected country
                    function stripDialCode(value) {
                        const countryData = iti.getSelectedCountryData();
                        if (!countryData || !countryData.dialCode) return value;
                        value = value.trim();
                        if (value.startsWith('+' + countryData.dialCode)) {
                            value = value.slice(1 + countryData.dialCode.length).trim();
                        } else if (value.startsWith('+')) {
                            value = value.slice(1).trim();
                        }
                        return value;
                    }

                    // Format the current input value as a national phone number, preserving cursor
                    function formatPhoneNumber() {
                        if (typeof intlTelInputUtils === 'undefined') return;
                        const countryData = iti.getSelectedCountryData();
                        if (!countryData || !countryData.iso2) return;
                        const raw = phoneInput.value;
                        const digits = raw.replace(/\D/g, '');
                        if (!digits) { phoneInput.value = ''; return; }
                        try {
                            const cursorPos = phoneInput.selectionStart;
                            const digitsBeforeCursor = raw.slice(0, cursorPos).replace(/\D/g, '').length;
                            const formatted = intlTelInputUtils.formatNumber(
                                digits, countryData.iso2, intlTelInputUtils.numberFormat.NATIONAL
                            );
                            if (formatted && formatted !== raw) {
                                phoneInput.value = formatted;
                                // Restore cursor by matching digit count
                                let newPos = formatted.length;
                                let dc = 0;
                                for (let i = 0; i < formatted.length; i++) {
                                    if (/\d/.test(formatted[i])) {
                                        dc++;
                                        if (dc === digitsBeforeCursor) { newPos = i + 1; break; }
                                    }
                                }
                                phoneInput.setSelectionRange(newPos, newPos);
                            }
                        } catch (e) { /* skip formatting on error */ }
                    }

                    // Auto-detect country from a +dialcode number, switch flag, then format
                    let countryDetectTimer = null;
                    function detectAndSetCountry(value) {
                        try {
                            iti.setNumber(value); // sets flag + strips dial code into input
                            const countryData = iti.getSelectedCountryData();
                            if (countryData && countryData.dialCode) {
                                $('#country-code-input').val('+' + countryData.dialCode);
                                $('#region-code-input').val(countryData.iso2 ?? '');
                            }
                            formatPhoneNumber();
                        } catch (e) {
                            phoneInput.value = stripDialCode(value);
                            formatPhoneNumber();
                        }
                    }

                    // Format normally; if starts with +, debounce 400ms to detect country
                    phoneInput.addEventListener('input', function() {
                        clearTimeout(countryDetectTimer);
                        if (this.value.startsWith('+')) {
                            countryDetectTimer = setTimeout(function() {
                                detectAndSetCountry(phoneInput.value.trim());
                            }, 400);
                        } else {
                            formatPhoneNumber();
                        }
                    });

                    // Paste: detect country immediately (no debounce needed)
                    phoneInput.addEventListener('paste', function() {
                        clearTimeout(countryDetectTimer);
                        setTimeout(function() {
                            const val = phoneInput.value.trim();
                            if (val.startsWith('+')) {
                                detectAndSetCountry(val);
                            } else {
                                formatPhoneNumber();
                            }
                        }, 0);
                    });

                    // Update hidden fields, strip dial code, and reformat for new country
                    phoneInput.addEventListener('countrychange', function() {
                        const countryData = iti.getSelectedCountryData();
                        if (countryData && countryData.dialCode) {
                            $('#country-code-input').val('+' + countryData.dialCode);
                            $('#region-code-input').val(countryData.iso2 ?? '');
                        }
                        phoneInput.value = stripDialCode(phoneInput.value);
                        formatPhoneNumber();
                    });

                    // Set initial hidden field values and format pre-filled value after utils load
                    setTimeout(function() {
                        const initialCountryData = iti.getSelectedCountryData();
                        if (initialCountryData && initialCountryData.dialCode) {
                            $('#country-code-input').val('+' + initialCountryData.dialCode);
                            $('#region-code-input').val(initialCountryData.iso2 ?? '');
                        }
                        if (phoneInput.value) {
                            phoneInput.value = stripDialCode(phoneInput.value);
                            formatPhoneNumber();
                        }
                    }, 1000);
                } catch (error) {
                    // Silently handle error
                }
            }
            
            // Initialize phone input when Details tab is shown
            $('#editItemTabs a[href="#listing"]').on('shown.bs.tab', function() {
                setTimeout(initPhoneInput, 300);
            });
            
            // Also initialize on page load if Details tab is already visible
            if ($('#listing').hasClass('active') || $('#listing').hasClass('show')) {
                setTimeout(initPhoneInput, 500);
            } else {
                // Initialize after a short delay to ensure library is loaded
                setTimeout(initPhoneInput, 200);
            }
            
            // Language switching for custom fields - use event delegation
            $(document).on('change', '#custom-fields-language-selector', function() {
                const selectedLangId = $(this).val();
                
                // Hide all language sections and remove required from hidden fields
                $('#custom .custom-fields-language-section').each(function() {
                    $(this).hide();
                    // Remove required attribute from all inputs in hidden sections
                    $(this).find('input[required], select[required], textarea[required]').each(function() {
                        $(this).data('was-required', true);
                        $(this).removeAttr('required');
                    });
                });
                
                // Show selected language section and restore required attributes
                const $selectedSection = $(`#custom .custom-fields-language-section[data-language-id="${selectedLangId}"]`);
                $selectedSection.show();
                $selectedSection.find('input[data-was-required="true"], select[data-was-required="true"], textarea[data-was-required="true"]').each(function() {
                    $(this).attr('required', 'required');
                });
            });
            
            // Initialize: Show default language custom fields and mark required fields
            setTimeout(function() {
                const defaultCustomLangId = $('#custom-fields-language-selector').val();
                if (defaultCustomLangId) {
                    // Hide all sections first
                    $('#custom .custom-fields-language-section').each(function() {
                        $(this).hide();
                        // Mark required fields in hidden sections
                        $(this).find('input[required], select[required], textarea[required]').each(function() {
                            $(this).data('was-required', true);
                            $(this).removeAttr('required');
                        });
                    });
                    
                    // Show default language section and restore required
                    const $defaultSection = $(`#custom .custom-fields-language-section[data-language-id="${defaultCustomLangId}"]`);
                    $defaultSection.show();
                    // Restore required for fields that were marked
                    $defaultSection.find('input[data-was-required="true"], select[data-was-required="true"], textarea[data-was-required="true"]').each(function() {
                        $(this).attr('required', 'required');
                    });
                    // Add required for fields that should be required (newly created fields)
                    $defaultSection.find('input[data-should-be-required="true"], select[data-should-be-required="true"], textarea[data-should-be-required="true"]').each(function() {
                        $(this).attr('required', 'required');
                    });
                }
            }, 100);

            $('#category-select').on('change', function() {
                let categoryId = $(this).val();
                $.ajax({
                    url: `/get-custom-fields/${categoryId}`,
                    type: 'GET',
                    data: {
                        item_id: {{ $item->id }}
                    },
                    success: function(response) {
                        let html = '';
                        
                        // Add language selector for custom fields
                        html += `<div class="row mb-3">
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">{{ __('Extra Details') }}</h5>
                                    <div class="d-flex align-items-center">
                                        <label class="me-2 mb-0">{{ __('Select Language') }}:</label>
                                        <select class="form-control form-control-sm" id="custom-fields-language-selector" style="width: 200px;">
                                            @foreach ($languages as $lang)
                                                <option value="{{ $lang->id }}" data-code="{{ $lang->code }}" {{ $lang->id == $defaultLanguage->id ? 'selected' : '' }}>
                                                    {{ $lang->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>`;

                        html += `<div class="row">`;

                        if (response.fields.length === 0) {
                            html += `<div class="col-12"><p class="text-muted">{{ __('No custom fields for this category.') }}</p></div>`;
                        } else {
                            // Filter translatable fields (fields that have translations)
                            const translatableFields = response.fields.filter(field => field.has_translations || field.translations_count > 0);
                            
                            // Default language - show all fields
                            html += `<div class="col-12 custom-fields-language-section" data-language-id="${defaultLanguageId}"><div class="row">`;
                            
                        response.fields.forEach(function(field) {
                                const isRequired = field.required ? 'required' : '';
                            html += `<div class="col-md-6 mb-3">`;
                                html += `<label>${field.name}${field.required ? ' <span class="text-danger">*</span>' : ''}</label>`;

                            if (field.type === 'textbox') {
                                    html += `<input type="text" name="custom_fields[${field.id}]" class="form-control custom-field-input" ${isRequired} value="${field.value ?? ''}">`;
                            } else if (field.type === 'number') {
                                    html += `<input type="number" name="custom_fields[${field.id}]" class="form-control custom-field-input" ${isRequired} value="${field.value ?? ''}">`;
                            } else if (field.type === 'fileinput') {
                                const fileUrl = Array.isArray(field.value) ? (field.value[0] || '') : (field.value || '');
                                if (fileUrl) {
                                    const ext = fileUrl.split('.').pop().split('?')[0].toLowerCase();
                                    const isImage = ['jpg','jpeg','png','gif','webp','svg'].includes(ext);
                                    html += `<div class="mb-2 p-2 border rounded d-flex align-items-center gap-2">`;
                                    if (isImage) {
                                        html += `<img src="${fileUrl}" alt="${field.name}" width="80" height="80" style="object-fit: cover; border-radius: 4px;">`;
                                    } else {
                                        html += `<i class="fas fa-file-alt fa-2x text-secondary"></i>`;
                                    }
                                    html += `<a href="${fileUrl}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i> {{ __('View File') }}</a>`;
                                    html += `</div>`;
                                }
                                const fileRequired = fileUrl ? '' : isRequired;
                                    html += `<input type="file" name="custom_field_files[${field.id}]" class="form-control custom-field-input" ${fileRequired}>`;
                                } else if (field.type === 'dropdown' || field.type === 'radio') {
                                    const options = Array.isArray(field.values) ? field.values : JSON.parse(field.values ?? '[]');
                                    html += `<select name="custom_fields[${field.id}]" class="form-select custom-field-input" ${isRequired}>`;
                                    html += `<option value="">{{ __('Select') }}</option>`;
                                options.forEach(option => {
                                        const selected = (field.value === option) ? 'selected' : '';
                                        html += `<option value="${option}" ${selected}>${option}</option>`;
                                });
                                html += `</select>`;
                            } else if (field.type === 'checkbox') {
                                    const options = Array.isArray(field.values) ? field.values : JSON.parse(field.values ?? '[]');
                                    // Handle checkbox value - it can be string, array, or already processed
                                    let fieldValueArray = [];
                                    if (field.value) {
                                        if (Array.isArray(field.value)) {
                                            fieldValueArray = field.value;
                                        } else if (typeof field.value === 'string') {
                                            // Try to parse if it's a JSON string
                                            try {
                                                const parsed = JSON.parse(field.value);
                                                fieldValueArray = Array.isArray(parsed) ? parsed : [parsed];
                                            } catch (e) {
                                                // If not JSON, treat as comma-separated or single value
                                                fieldValueArray = field.value.includes(',') ? field.value.split(',').map(v => v.trim()) : [field.value];
                                            }
                                        } else {
                                            fieldValueArray = [field.value];
                                        }
                                    }
                                options.forEach(option => {
                                        const checked = fieldValueArray.includes(option) || fieldValueArray.includes(String(option)) ? 'checked' : '';
                                    html += `
                            <div class="form-check">
                                        <input class="form-check-input custom-field-checkbox" type="checkbox" name="custom_fields[${field.id}][]" value="${option}" ${checked} ${isRequired}>
                                <label class="form-check-label">${option}</label>
                            </div>
                        `;
                                });
                            }
                                html += `</div>`;
                            });
                            
                            html += `</div></div>`;
                            
                            // Other language fields - only show translatable textbox fields
                            languages.forEach(function(lang) {
                                if (lang.id != defaultLanguageId) {
                                    html += `<div class="col-12 custom-fields-language-section" data-language-id="${lang.id}" style="display: none;">`;
                                    html += `<div class="row">`;
                                    
                                    let hasTranslatableFields = false;
                                    
                                    // Show all textbox type fields for other languages (regardless of whether they have translations)
                                    response.fields.forEach(function(field) {
                                        // Only show textbox type fields for other languages
                                        if (field.type !== 'textbox') return;
                                        
                                        hasTranslatableFields = true;
                                        // Get translated value if exists
                                        const translatedValue = (field.translated_values && field.translated_values[lang.id]) ? field.translated_values[lang.id] : '';
                                        const displayValue = Array.isArray(translatedValue) ? (translatedValue[0] || '') : translatedValue;
                                        
                                        // Translation fields are NOT required - only default language fields are required
                                        html += `<div class="col-md-6 mb-3">`;
                                        html += `<label>${field.name}${field.required ? ' <span class="text-danger">*</span>' : ''}</label>`;
                                        html += `<input type="text" name="custom_field_translations[${lang.id}][${field.id}]" class="form-control custom-field-input-translation" value="${displayValue}">`;
                            html += `</div>`;
                        });

                                    if (!hasTranslatableFields) {
                                        html += `<div class="col-12"><p class="text-muted">{{ __('No translatable custom fields for this language.') }}</p></div>`;
                                    }

                                    html += `</div></div>`;
                        }
                            });
                        }

                        html += `</div>`;

                        // Add navigation buttons for custom fields
                        html += `<div class="mt-4 d-flex justify-content-between">
                            <button type="button" class="btn btn-primary btn-prev-tab" data-prev-tab="listing">{{ __('Previous') }}</button>
                            <button type="button" class="btn btn-primary btn-next-tab" data-next-tab="images">{{ __('Next') }}</button>
                        </div>`;

                        $('#custom').html(html);
                        
                        // Update hasCustomFields status
                        updateCustomFieldsStatus();
                        
                        // Language switching for custom fields - use event delegation to ensure it works after AJAX
                        $(document).off('change', '#custom-fields-language-selector').on('change', '#custom-fields-language-selector', function() {
                            const selectedLangId = $(this).val();
                            
                            // Hide all language sections and remove required from hidden fields
                            $('#custom .custom-fields-language-section').each(function() {
                                $(this).hide();
                                // Remove required attribute from all inputs in hidden sections
                                $(this).find('input[required], select[required], textarea[required]').each(function() {
                                    $(this).data('was-required', true);
                                    $(this).removeAttr('required');
                                });
                            });
                            
                            // Show selected language section and restore required attributes
                            const $selectedSection = $(`#custom .custom-fields-language-section[data-language-id="${selectedLangId}"]`);
                            $selectedSection.show();
                            // Restore required for fields that were marked
                            $selectedSection.find('input[data-was-required="true"], select[data-was-required="true"], textarea[data-was-required="true"]').each(function() {
                                $(this).attr('required', 'required');
                            });
                            // Add required for fields that should be required (newly created fields)
                            $selectedSection.find('input[data-should-be-required="true"], select[data-should-be-required="true"], textarea[data-should-be-required="true"]').each(function() {
                                $(this).attr('required', 'required');
                            });
                        });
                        
                        // Initialize: Show default language fields
                        setTimeout(function() {
                            const defaultCustomLangId = $('#custom-fields-language-selector').val();
                            if (defaultCustomLangId) {
                                $('#custom .custom-fields-language-section').hide();
                                $(`#custom .custom-fields-language-section[data-language-id="${defaultCustomLangId}"]`).show();
                            }
                        }, 100);

                        // Handle job category and price optional logic
                        const isJobCategory = response.is_job_category;
                        const isPriceOptional = response.price_optional;
                        
                        if (isJobCategory) {
                            // Job category: show salary fields, hide price
                            $('#price-field').hide();
                            $('#price-input').removeAttr('required');
                            $('#salary-fields').show();
                            
                            // Update salary field labels and requirements
                            if (isPriceOptional) {
                                // Both job category AND price optional: salary is optional
                                $('#min-salary-label').html('{{ __('Min Salary') }}');
                                $('#max-salary-label').html('{{ __('Max Salary') }}');
                                $('#min-salary-input').removeAttr('required');
                                $('#max-salary-input').removeAttr('required');
                            } else {
                                // Job category but price not optional: salary is required
                                $('#min-salary-label').html('{{ __('Min Salary') }} <span class="text-danger">*</span>');
                                $('#max-salary-label').html('{{ __('Max Salary') }} <span class="text-danger">*</span>');
                                $('#min-salary-input').attr('required', 'required');
                                $('#max-salary-input').attr('required', 'required');
                            }
                        } else {
                            // Not a job category: show price field, hide salary
                            $('#price-field').show();
                            $('#salary-fields').hide();
                            
                            if (isPriceOptional) {
                                // Price optional: remove required
                                $('#price-label').html('{{ __('Price') }}');
                                $('#price-input').removeAttr('required');
                            } else {
                                // Price not optional: make required
                                $('#price-label').html('{{ __('Price') }} <span class="text-danger">*</span>');
                                $('#price-input').attr('required', 'required');
                            }
                        }
                    }
                });
            });


            // Toggle subcategories on click
            $('.toggle-button').on('click', function() {
                $(this).siblings('.subcategories').toggle();
                $(this).toggleClass('open');
            });

            // Tab navigation with validation
            let hasCustomFields = false;
            let navigationAllowed = true; // Allow navigation in update form (no category selection needed)

            // Update hasCustomFields when custom fields are loaded
            function updateCustomFieldsStatus() {
                hasCustomFields = $('#custom .custom-field-input').length > 0;
            }

            // Initialize hasCustomFields
            updateCustomFieldsStatus();

            // Prevent direct tab clicking - use Next/Previous buttons
            $(document).on('click', '#editItemTabs a[data-bs-toggle="tab"]', function(e) {
                const targetTab = $(this).attr('href');
                const currentTab = $('.tab-pane.active').attr('id');

                // If navigation is not allowed, prevent it
                if (!navigationAllowed) {
                    e.preventDefault();
                    e.stopPropagation();
                    e.stopImmediatePropagation();
                    showErrorToast('Please use the Next/Previous buttons to navigate between tabs.');
                    return false;
                }
            });

            // Also prevent Bootstrap tab event
            $('#editItemTabs a[data-bs-toggle="tab"]').on('show.bs.tab', function(e) {
                // If navigation is not allowed, prevent it
                if (!navigationAllowed) {
                    e.preventDefault();
                    // showErrorToast('Please use the Next/Previous buttons to navigate between tabs.');
                    return false;
                }
            });

            // Next button handler
            $(document).on('click', '.btn-next-tab', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const nextTab = $(this).data('next-tab');
                const currentTab = $('.tab-pane.active').attr('id');

                // Validate current tab before moving
                if (!validateCurrentTab(currentTab)) {
                    return false;
                }

                // Enable navigation temporarily
                navigationAllowed = true;

                // Re-enable the target tab link temporarily
                let targetTabLink = null;
                if (nextTab === 'custom-or-images') {
                    targetTabLink = hasCustomFields ? $('[href="#custom"]') : $('[href="#images"]');
                } else {
                    targetTabLink = $('[href="#' + nextTab + '"]');
                }

                if (targetTabLink.length) {
                    targetTabLink.css('pointer-events', 'auto').css('cursor', 'pointer');
                }

                // Handle special case: custom-or-images
                if (nextTab === 'custom-or-images') {
                    if (hasCustomFields) {
                        $('[href="#custom"]').tab('show');
                    } else {
                        $('[href="#images"]').tab('show');
                    }
                } else {
                    $('[href="#' + nextTab + '"]').tab('show');

                    // Initialize map if navigating to address tab
                    if (nextTab === 'address') {
                        setTimeout(() => {
                            initMap();
                        }, 300);
                    }
                }

                // Ensure the tab content is visible and buttons are shown
                setTimeout(() => {
                    const activeTab = $('.tab-pane.active');
                    if (activeTab.length) {
                        activeTab.addClass('show').css('display', 'block');
                    }
                }, 100);

                // Disable navigation and tab links after tab switch
                setTimeout(() => {
                    navigationAllowed = false;
                    if (targetTabLink && targetTabLink.length) {
                        targetTabLink.css('pointer-events', 'none').css('cursor', 'not-allowed');
                    }
                }, 200);
            });

            // Previous button handler
            $(document).on('click', '.btn-prev-tab', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const prevTab = $(this).data('prev-tab');

                // Enable navigation temporarily
                navigationAllowed = true;

                // Re-enable the target tab link temporarily
                let targetTabLink = null;
                if (prevTab === 'custom-or-images') {
                    targetTabLink = hasCustomFields ? $('[href="#custom"]') : $('[href="#listing"]');
                } else {
                    targetTabLink = $('[href="#' + prevTab + '"]');
                }

                if (targetTabLink && targetTabLink.length) {
                    targetTabLink.css('pointer-events', 'auto').css('cursor', 'pointer');
                }

                // Handle special case: custom-or-images
                if (prevTab === 'custom-or-images') {
                    if (hasCustomFields) {
                        $('[href="#custom"]').tab('show');
                    } else {
                        $('[href="#listing"]').tab('show');
                    }
                } else {
                    $('[href="#' + prevTab + '"]').tab('show');
                }

                // Ensure the tab content is visible and buttons are shown
                setTimeout(() => {
                    const activeTab = $('.tab-pane.active');
                    if (activeTab.length) {
                        activeTab.addClass('show').css('display', 'block');
                    }
                }, 100);

                // Disable navigation and tab links after tab switch
                setTimeout(() => {
                    navigationAllowed = false;
                    if (targetTabLink && targetTabLink.length) {
                        targetTabLink.css('pointer-events', 'none').css('cursor', 'not-allowed');
                    }
                }, 200);
            });

            // Validation function for current tab
            function validateCurrentTab(tabId) {
                let isValid = true;
                let firstInvalidField = null;

                if (tabId === 'listing') {
                    const name = $('#name-input').val().trim();
                    const description = $('#description-input').val().trim();
                    const price = $('#price-input').val();
                    const minSalary = $('#min-salary-input').val();
                    const maxSalary = $('#max-salary-input').val();
                    const contact = $('#contact-input').val().trim();

                    if (!name) {
                        showErrorToast('Please enter a title.');
                        $('#name-input').focus();
                        isValid = false;
                    } else if (!description) {
                        showErrorToast('Please enter a description.');
                        $('#description-input').focus();
                        isValid = false;
                    } else if ($('#price-field').is(':visible') && $('#price-input').attr('required') && !price) {
                        showErrorToast('Please enter a price.');
                        $('#price-input').focus();
                        isValid = false;
                    } else if ($('#salary-fields').is(':visible')) {
                        const minSalaryRequired = $('#min-salary-input').attr('required');
                        const maxSalaryRequired = $('#max-salary-input').attr('required');
                        
                        if (minSalaryRequired && !minSalary) {
                            showErrorToast('Please enter a minimum salary.');
                            $('#min-salary-input').focus();
                            isValid = false;
                        } else if (maxSalaryRequired && !maxSalary) {
                            showErrorToast('Please enter a maximum salary.');
                            $('#max-salary-input').focus();
                            isValid = false;
                        } else if (minSalary && maxSalary && parseFloat(minSalary) > parseFloat(maxSalary)) {
                            showErrorToast('Min salary cannot be greater than max salary.');
                            $('#min-salary-input').focus();
                            isValid = false;
                        }
                    }

                    // Phone number validation
                    if (isValid && contact && phoneIti) {
                        try {
                            if (typeof intlTelInputUtils !== 'undefined' && !phoneIti.isValidNumber()) {
                                showErrorToast('Please enter a valid phone number for the selected country.');
                                $('#contact-input').focus();
                                isValid = false;
                            }
                        } catch (e) {
                            // Skip validation if utils not loaded
                        }
                    }

                } else if (tabId === 'custom') {
                    // Validate required custom fields (only default language fields)
                    $('#custom .custom-field-input[required]').each(function() {
                        const $field = $(this);
                        if ($field.is(':file')) {
                            if (!$field[0].files || $field[0].files.length === 0) {
                                if (!firstInvalidField) {
                                    firstInvalidField = $field;
                                }
                                isValid = false;
                                return false;
                            }
                        } else if ($field.is('select')) {
                            if (!$field.val()) {
                                if (!firstInvalidField) {
                                    firstInvalidField = $field;
                                }
                                isValid = false;
                                return false;
                            }
                        } else if (!$field.val().trim()) {
                            if (!firstInvalidField) {
                                firstInvalidField = $field;
                            }
                            isValid = false;
                            return false;
                        }
                    });

                    if (!isValid && firstInvalidField) {
                        showErrorToast('Please fill all required custom fields.');
                        firstInvalidField.focus();
                    }

                    // Validate checkbox groups
                    $('.custom-field-checkbox[required]').each(function() {
                        const name = $(this).attr('name');
                        if (!$('input[name="' + name + '"]:checked').length) {
                            showErrorToast('Please select at least one option for required checkbox fields.');
                            isValid = false;
                            return false;
                        }
                    });
                } else if (tabId === 'images') {
                    // Images are optional in update form
                } else if (tabId === 'address') {
                    const lat = $('#latitude-input').val();
                    const lng = $('#longitude-input').val();

                    if (!lat || !lng) {
                        showErrorToast('Please select a location on the map.');
                        isValid = false;
                    }
                }

                return isValid;
            }

            // URL validation helper
            function isValidUrl(string) {
                if (!string || !string.trim()) return true; // Empty is valid (nullable)
                try {
                    const url = new URL(string);
                    return url.protocol === 'http:' || url.protocol === 'https:';
                } catch (_) {
                    return false;
                }
            }

            // Pre-submit validation function (called by global form handler)
            window.validateAdvertisementUpdateForm = function() {
                // Validate all tabs before submit
                const tabs = ['listing', 'images', 'address'];
                if (hasCustomFields) {
                    tabs.splice(1, 0, 'custom');
                }

                let allValid = true;
                let firstInvalidTab = null;

                for (let i = 0; i < tabs.length; i++) {
                    const isValid = validateCurrentTab(tabs[i]);
                    if (!isValid) {
                        allValid = false;
                        if (!firstInvalidTab) {
                            firstInvalidTab = tabs[i];
                        }
                    }
                }
                
                if (!allValid && firstInvalidTab) {
                    // Enable navigation temporarily to switch to invalid tab
                    navigationAllowed = true;
                    $('[href="#' + firstInvalidTab + '"]').css('pointer-events', 'auto').css('cursor', 'pointer').tab('show');
                    setTimeout(() => {
                        navigationAllowed = false;
                    }, 200);
                    return false; // Prevent form submission
                }

                // Normalize contact: send digits-only national number to backend
                if (phoneIti) {
                    try {
                        const rawContact = $('#contact-input').val().trim();
                        if (rawContact) {
                            let nationalDigits = rawContact.replace(/\D/g, '');
                            $('#contact-input').val(nationalDigits);
                        }
                    } catch (e) {
                        // Keep original value on error
                    }
                }

                return true; // Allow form submission
            };
        });
    </script>
    <script>
        document.querySelectorAll('input[name="selected_category"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const selectedName = this.closest('label').innerText.trim();
                document.querySelector('.current-category input').value = selectedName;
            });
        });
    </script>

    <script>
        document.getElementById('save-subcategory').addEventListener('click', function() {
            const selectedRadio = document.querySelector('input[name="selected_category"]:checked');
            if (selectedRadio) {
                const selectedId = selectedRadio.value;
                const selectedName = selectedRadio.closest('label').innerText.trim();

                const categorySelect = document.getElementById('category-select');

                // Clear current options
                categorySelect.innerHTML = '';

                // Add the newly selected category
                const option = document.createElement('option');
                option.value = selectedId;
                option.text = selectedName;
                option.selected = true;

                categorySelect.appendChild(option);

                $('#category-select').trigger('change');

                // Close the modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('subcategory-modal'));
                modal.hide();
            }
        });
    </script>

    <script>
        // Map initialization using API endpoint
        let map, marker;
        let mapInitialized = false;
        let searchTimeout;

        function initMap() {
            // Check if map is already initialized
            if (mapInitialized && map) {
                setTimeout(() => {
                    if (map && typeof map.invalidateSize === 'function') {
                        map.invalidateSize();
                    }
                }, 100);
                return;
            }

            // Check if map container exists
            const mapContainer = document.getElementById('map');
            if (!mapContainer) {
                return;
            }

            const defaultLat = parseFloat('{{ $item->latitude ?? '0' }}') || 20.5937;
            const defaultLng = parseFloat('{{ $item->longitude ?? '0' }}') || 78.9629;

            try {
                // Initialize Leaflet map
                map = L.map('map').setView([defaultLat, defaultLng], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);

            marker = L.marker([defaultLat, defaultLng], {
                draggable: true
            }).addTo(map);

            updateLatLngInputs(defaultLat, defaultLng);
            fetchAddressFromCoords(defaultLat, defaultLng);

                // Handle marker drag
            marker.on('dragend', function(e) {
                const pos = marker.getLatLng();
                updateLatLngInputs(pos.lat, pos.lng);
                fetchAddressFromCoords(pos.lat, pos.lng);
            });

                // Handle map click
                map.on('click', function(e) {
                    const lat = e.latlng.lat;
                    const lng = e.latlng.lng;
                marker.setLatLng([lat, lng]);
                updateLatLngInputs(lat, lng);
                    fetchAddressFromCoords(lat, lng);
            });

                mapInitialized = true;
            } catch (error) {
                // Silently handle map initialization error
            }
        }

        function updateLatLngInputs(lat, lng) {
            document.getElementById("latitude-input").value = lat;
            document.getElementById("longitude-input").value = lng;
        }

        // Location search functionality
        function searchLocation(query) {
            if (!query || query.length < 3) {
                $('#search-results').hide();
                return;
            }

            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                $.ajax({
                    url: '{{ url("api/get-location") }}',
                    type: 'GET',
                    data: {
                        search: query,
                        lang: '{{ app()->getLocale() }}'
                    },
                    headers: {
                        'Content-Language': '{{ app()->getLocale() }}'
                    },
                    success: function(response) {
                        if (response && response.status && response.data) {
                            displaySearchResults(response.data);
                        } else if (response && Array.isArray(response)) {
                            displaySearchResults(response);
                        } else if (response && response.data) {
                            displaySearchResults(response.data);
                        } else {
                            $('#search-results').hide();
                        }
                    },
                    error: function(error) {
                        $('#search-results').hide();
                    }
                });
            }, 500);
        }
        
        function displaySearchResults(data) {
            const resultsContainer = $('#search-results');
            resultsContainer.empty();
            
            let hasResults = false;
            
            // Handle Google Places API autocomplete response
            if (data && data.predictions && Array.isArray(data.predictions) && data.predictions.length > 0) {
                data.predictions.forEach(function(prediction) {
                    const item = $('<div class="p-2 border-bottom search-result-item" style="cursor: pointer; transition: background 0.2s;"></div>');
                    item.html('<i class="fas fa-map-marker-alt text-primary me-2"></i>' + (prediction.description || prediction.name || ''));
                    item.on('click', function(e) {
                        e.stopPropagation();
                        if (prediction.place_id) {
                            selectLocationFromSearch(prediction.place_id);
                        } else if (prediction.latitude && prediction.longitude) {
                            selectLocationFromCoords(prediction.latitude, prediction.longitude);
                        }
                        resultsContainer.hide();
                        $('#location-search').val(prediction.description || prediction.name || '');
                    });
                    item.on('mouseenter', function() {
                        $(this).css('background', '#f5f5f5');
                    });
                    item.on('mouseleave', function() {
                        $(this).css('background', 'white');
                    });
                    resultsContainer.append(item);
                    hasResults = true;
                });
            } 
            // Handle local database results (array of cities/areas)
            else if (data && Array.isArray(data) && data.length > 0) {
                data.forEach(function(location) {
                    const cityName = location.city_translation || location.city || '';
                    const stateName = location.state_translation || location.state || '';
                    const countryName = location.country_translation || location.country || '';
                    const areaName = location.area_translation || location.area || '';
                    
                    const address = [areaName, cityName, stateName, countryName].filter(Boolean).join(', ');
                    if (!address) return; // Skip if no address
                    
                    const item = $('<div class="p-2 border-bottom search-result-item" style="cursor: pointer; transition: background 0.2s;"></div>');
                    item.html('<i class="fas fa-map-marker-alt text-primary me-2"></i>' + address);
                    item.on('click', function(e) {
                        e.stopPropagation();
                        if (location.latitude && location.longitude) {
                            selectLocationFromCoords(location.latitude, location.longitude);
                            resultsContainer.hide();
                            $('#location-search').val(address);
                        }
                    });
                    item.on('mouseenter', function() {
                        $(this).css('background', '#f5f5f5');
                    });
                    item.on('mouseleave', function() {
                        $(this).css('background', 'white');
                    });
                    resultsContainer.append(item);
                    hasResults = true;
                });
            }
            
            if (hasResults) {
                resultsContainer.show();
            } else {
                resultsContainer.hide();
            }
        }
        
        function selectLocationFromSearch(placeId) {
            $.ajax({
                url: '{{ url("api/get-location") }}',
                type: 'GET',
                data: {
                    place_id: placeId,
                    lang: '{{ app()->getLocale() }}'
                },
                headers: {
                    'Content-Language': '{{ app()->getLocale() }}'
                },
                success: function(response) {
                    if (response.status && response.data) {
                        const data = response.data;
                        if (data.results && data.results[0] && data.results[0].geometry && data.results[0].geometry.location) {
                            const lat = data.results[0].geometry.location.lat;
                            const lng = data.results[0].geometry.location.lng;
                            selectLocationFromCoords(lat, lng);
                        }
                    }
                },
                error: function(error) {
                    // Silently handle error
                }
            });
        }
        
        function selectLocationFromCoords(lat, lng) {
            if (map && marker) {
                map.setView([lat, lng], 13);
                marker.setLatLng([lat, lng]);
                updateLatLngInputs(lat, lng);
                fetchAddressFromCoords(lat, lng);
            }
        }
        
        // Locate me functionality
        function locateUser() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        selectLocationFromCoords(lat, lng);
                    },
                    function(error) {
                        alert('Unable to get your location. Please select manually on the map.');
                    }
                );
            } else {
                alert('Geolocation is not supported by your browser.');
            }
        }

        function fetchAddressFromCoords(lat, lng) {
            $.ajax({
                url: '{{ url("api/get-location") }}',
                type: 'GET',
                data: {
                    lat: lat,
                    lng: lng,
                    lang: '{{ app()->getLocale() }}'
                },
                headers: {
                    'Content-Language': '{{ app()->getLocale() }}'
                },
                success: function(response) {
                    let fullAddressText = '';
                    let countryName = '';
                    let stateName = '';
                    let cityName = '';
                    
                    // Handle different response formats
                    if (response && response.data && (response.error === false || !response.error || response.status === 'success')) {
                        const data = response.data;
                        
                        // Handle Google Places API response (data.results array)
                        if (data.results && Array.isArray(data.results) && data.results.length > 0) {
                            const result = data.results[0];
                            fullAddressText = result.formatted_address || '';
                            
                            // Extract address components
                            if (result.address_components && Array.isArray(result.address_components)) {
                                result.address_components.forEach(function(component) {
                                    if (component.types && Array.isArray(component.types)) {
                                        if (component.types.includes('country')) {
                                            countryName = component.long_name || component.short_name || '';
                                        }
                                        if (component.types.includes('administrative_area_level_1')) {
                                            stateName = component.long_name || component.short_name || '';
                                        }
                                        if (component.types.includes('locality') || component.types.includes('administrative_area_level_2')) {
                                            if (!cityName) {
                                                cityName = component.long_name || component.short_name || '';
                                            }
                                        }
                                    }
                                });
                            }
                        } 
                        // Handle local database response
                        else if (data && (data.city || data.city_translation)) {
                            const area = data.area_translation || data.area || '';
                            const city = data.city_translation || data.city || '';
                            const state = data.state_translation || data.state || '';
                            const country = data.country_translation || data.country || '';
                            
                            fullAddressText = [area, city, state, country].filter(Boolean).join(', ');
                            
                            countryName = data.country_translation || data.country || '';
                            stateName = data.state_translation || data.state || '';
                            cityName = data.city_translation || data.city || '';
                        }
                        // Handle array response
                        else if (Array.isArray(data) && data.length > 0) {
                            const location = data[0];
                            if (location.formatted_address) {
                                fullAddressText = location.formatted_address;
                            } else if (location.address) {
                                fullAddressText = location.address;
                            } else {
                                const area = location.area_translation || location.area || '';
                                const city = location.city_translation || location.city || '';
                                const state = location.state_translation || location.state || '';
                                const country = location.country_translation || location.country || '';
                                
                                fullAddressText = [area, city, state, country].filter(Boolean).join(', ');
                            }
                            countryName = location.country_translation || location.country || '';
                            stateName = location.state_translation || location.state || '';
                            cityName = location.city_translation || location.city || '';
                        }
                    } 
                    // Handle direct response without status wrapper
                    else if (response && (response.formatted_address || response.address || response.city || response.city_translation)) {
                        if (response.formatted_address) {
                            fullAddressText = response.formatted_address;
                        } else if (response.address) {
                            fullAddressText = response.address;
                        } else {
                            const area = response.area_translation || response.area || '';
                            const city = response.city_translation || response.city || '';
                            const state = response.state_translation || response.state || '';
                            const country = response.country_translation || response.country || '';
                            
                            fullAddressText = [area, city, state, country].filter(Boolean).join(', ');
                        }
                        countryName = response.country_translation || response.country || '';
                        stateName = response.state_translation || response.state || '';
                        cityName = response.city_translation || response.city || '';
                    }
                    
                    // Only use coordinates as last resort
                    if (!fullAddressText || fullAddressText.trim() === '') {
                        fullAddressText = lat + ', ' + lng;
                    }
                    
                    // Set all address fields
                    const addressInput = document.getElementById("address-hidden");
                    if (addressInput) {
                        addressInput.value = fullAddressText;
                    }
                    
                    const countryInput = document.getElementById("country-input");
                    if (countryInput) {
                        countryInput.value = countryName;
                    }
                    
                    const stateInput = document.getElementById("state-input");
                    if (stateInput) {
                        stateInput.value = stateName;
                    }
                    
                    const cityInput = document.getElementById("city-input");
                    if (cityInput) {
                        cityInput.value = cityName;
                    }
                    
                    // Show selected location info
                    if (fullAddressText) {
                        $('#selected-address-display').show();
                        $('#selected-address-text').text(fullAddressText);
                    }
                },
                error: function(error) {
                    // Try to use reverse geocoding or show coordinates
                    const fallbackAddress = lat + ', ' + lng;
                    const addressInput = document.getElementById("address-hidden");
                    if (addressInput) {
                        addressInput.value = fallbackAddress;
                    }
                    $('#selected-address-display').show();
                    $('#selected-address-text').text('Location: ' + fallbackAddress);
                }
            });
        }

        // Initialize map when address tab is shown
        $(document).ready(function() {
            // Listen for when address tab is shown
            $('a[href="#address"]').on('shown.bs.tab', function() {
                setTimeout(() => {
                    initMap();
                }, 300);
            });

            // Also check if address tab is already active on page load
            if ($('#address').hasClass('active') || $('#address').hasClass('show')) {
                setTimeout(() => {
                    initMap();
                }, 500);
            }
            
            // Initialize address display if address already exists
            @if ($item->address)
                const existingAddress = '{{ $item->address }}';
                if (existingAddress) {
                    $('#selected-address-display').show();
                    $('#selected-address-text').text(existingAddress);
                }
            @endif
            
            // Location search event handlers
            $('#location-search').on('input', function() {
                const query = $(this).val().trim();
                if (query.length >= 3) {
                    searchLocation(query);
                } else {
                    $('#search-results').hide();
                }
            });
            
            // Also handle keyup for better responsiveness
            $('#location-search').on('keyup', function(e) {
                if ([37, 38, 39, 40, 13, 27].indexOf(e.keyCode) !== -1) {
                    return;
                }
                const query = $(this).val().trim();
                if (query.length >= 3) {
                    searchLocation(query);
                } else {
                    $('#search-results').hide();
                }
            });
            
            // Hide search results when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('#location-search, #search-results').length) {
                    $('#search-results').hide();
                }
            });
            
            // Locate me button
            $('#locate-me-btn').on('click', function() {
                locateUser();
            });
            
            // Image upload handlers
            // Main image
            let isClickingButton = false;
            
            $('#main-image-btn').on('click', function(e) {
                e.stopPropagation();
                e.preventDefault();
                isClickingButton = true;
                const fileInput = document.getElementById('image-input');
                if (fileInput) {
                    fileInput.click();
                }
                    setTimeout(function() {
                    isClickingButton = false;
                }, 100);
            });
            
            $('#main-image-upload').on('click', function(e) {
                if (isClickingButton || $(e.target).closest('#main-image-btn, #main-image-preview, #remove-main-image').length > 0) {
                    return;
                }
                if (e.target === this || $(e.target).hasClass('upload-area')) {
                    const fileInput = document.getElementById('image-input');
                    if (fileInput) {
                        fileInput.click();
                    }
                }
            });
            
            $('#image-input').on('change', function(e) {
                e.stopPropagation();
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#main-image-preview-img').attr('src', e.target.result);
                        $('#main-image-preview').show();
                        $('#main-image-upload').find('p, button').hide();
                    };
                    reader.readAsDataURL(file);
                }
            });
            
            $('#remove-main-image').on('click', function(e) {
                e.stopPropagation();
                e.preventDefault();
                $('#image-input').val('');
                $('#main-image-preview').hide();
                $('#main-image-upload').find('p, button').show();
            });
            
            // Gallery images
            let isClickingGalleryButton = false;
            
            $('#gallery-images-btn').on('click', function(e) {
                e.stopPropagation();
                e.preventDefault();
                isClickingGalleryButton = true;
                const fileInput = document.getElementById('gallery-images-input');
                if (fileInput) {
                    fileInput.click();
                }
                    setTimeout(function() {
                    isClickingGalleryButton = false;
                }, 100);
            });
            
            $('#gallery-images-upload').on('click', function(e) {
                if (isClickingGalleryButton || $(e.target).closest('#gallery-images-btn, #gallery-images-preview, .remove-gallery-image').length > 0) {
                    return;
                }
                if (e.target === this || $(e.target).hasClass('upload-area')) {
                    const fileInput = document.getElementById('gallery-images-input');
                    if (fileInput) {
                        fileInput.click();
                    }
                }
            });
            
            // Store gallery files for removal
            let galleryFiles = [];
            
            $('#gallery-images-input').on('change', function(e) {
                const files = e.target.files;
                const preview = $('#gallery-images-preview');
                
                galleryFiles = Array.from(files);
                
                preview.empty();
                
                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const col = $('<div class="col-md-3 mb-2 gallery-image-item" data-file-index="' + i + '"></div>');
                        col.html(`
                            <div class="position-relative">
                                <img src="${e.target.result}" class="img-thumbnail" style="width: 100%; height: 150px; object-fit: cover;">
                                <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 remove-gallery-image" data-index="${i}">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        `);
                        preview.append(col);
                    };
                    reader.readAsDataURL(file);
                }
            });
            
            // Handle gallery image removal
            $(document).on('click', '.remove-gallery-image', function(e) {
                e.stopPropagation();
                e.preventDefault();
                const index = parseInt($(this).data('index'));
                const item = $(this).closest('.gallery-image-item');
                item.remove();
                
                // Update the file input
                const input = document.getElementById('gallery-images-input');
                if (input && input.files) {
                    const dt = new DataTransfer();
                    const files = Array.from(input.files);
                    files.forEach((file, i) => {
                        if (i !== index) {
                            dt.items.add(file);
                        }
                    });
                    input.files = dt.files;
                }
            });
            
            // Drag and drop for main image
            const mainUploadArea = document.getElementById('main-image-upload');
            if (mainUploadArea) {
                mainUploadArea.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    $(this).css('border-color', '#20c997');
                    $(this).css('background', '#f0fdfa');
                });
                
                mainUploadArea.addEventListener('dragleave', function(e) {
                    e.preventDefault();
                    $(this).css('border-color', '#ddd');
                    $(this).css('background', '#f9f9f9');
                });
                
                mainUploadArea.addEventListener('drop', function(e) {
                    e.preventDefault();
                    $(this).css('border-color', '#ddd');
                    $(this).css('background', '#f9f9f9');
                    
                    const files = e.dataTransfer.files;
                    if (files.length > 0) {
                        const file = files[0];
                        if (file.type.startsWith('image/')) {
                            const input = document.getElementById('image-input');
                            const dataTransfer = new DataTransfer();
                            dataTransfer.items.add(file);
                            input.files = dataTransfer.files;
                            $(input).trigger('change');
                        }
                    }
                });
            }
            
            // Drag and drop for gallery images
            const galleryUploadArea = document.getElementById('gallery-images-upload');
            if (galleryUploadArea) {
                galleryUploadArea.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    $(this).css('border-color', '#20c997');
                    $(this).css('background', '#f0fdfa');
                });
                
                galleryUploadArea.addEventListener('dragleave', function(e) {
                    e.preventDefault();
                    $(this).css('border-color', '#ddd');
                    $(this).css('background', '#f9f9f9');
                });
                
                galleryUploadArea.addEventListener('drop', function(e) {
                    e.preventDefault();
                    $(this).css('border-color', '#ddd');
                    $(this).css('background', '#f9f9f9');
                    
                    const files = e.dataTransfer.files;
                    if (files.length > 0) {
                        const input = document.getElementById('gallery-images-input');
                        const dataTransfer = new DataTransfer();
                        for (let i = 0; i < files.length; i++) {
                            if (files[i].type.startsWith('image/')) {
                                dataTransfer.items.add(files[i]);
                            }
                        }
                        input.files = dataTransfer.files;
                        $(input).trigger('change');
                    }
                });
            }
        });
        
        // Success callback function for advertisement form
        window.handleAdvertisementSuccess = function(response) {
            // Redirect to advertisement index page
            window.location.href = '{{ route('advertisement.index') }}';
        };
    </script>
@endsection
