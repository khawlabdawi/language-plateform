@extends('layouts.master')

@section('title', __('messages.edit_lesson') . ': ' . (LaravelLocalization::getCurrentLocale() == 'ar' ? $lesson->title_ar : $lesson->title_en))

@section('styles')
<style>
    :root {
        --main: #070D82;
        --main-dark: #050a5c;
        --light: #A6C5D7;
        --yellow: #FFC107;
        --bg-light: #F6F7FF;
        --shadow-sm: 0 10px 20px rgba(0,0,0,0.05);
        --shadow-hover: 0 20px 30px rgba(7,13,130,0.1);
    }

    /* البطاقة الرئيسية */
    .edit-card {
        background: rgba(255,255,255,0.96);
        backdrop-filter: blur(4px);
        border-radius: 40px;
        box-shadow: var(--shadow-sm);
        border: 1px solid rgba(166,197,215,0.3);
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .edit-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
    }
    .edit-card .card-header {
        background: linear-gradient(135deg, var(--yellow), #f0a500);
        padding: 1.2rem 1.5rem;
        border-bottom: none;
    }
    .edit-card .card-header h4 {
        font-weight: 800;
        color: var(--main-dark);
    }
    .edit-card .card-body {
        padding: 2rem;
    }

    /* تنسيق الحقول والمدخلات */
    .form-label {
        font-weight: 600;
        color: var(--main-dark);
        margin-bottom: 0.5rem;
    }
    .form-control, .form-select {
        border-radius: 60px;
        border: 1px solid rgba(7,13,130,0.2);
        padding: 0.6rem 1.2rem;
        transition: all 0.2s;
        background: rgba(255,255,255,0.9);
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--main);
        box-shadow: 0 0 0 3px rgba(7,13,130,0.1);
        outline: none;
    }
    .form-check-input {
        width: 1.2rem;
        height: 1.2rem;
        margin-top: 0.2rem;
        border-radius: 50%;
        border: 1px solid rgba(7,13,130,0.3);
        transition: all 0.2s;
    }
    .form-check-input:checked {
        background-color: var(--main);
        border-color: var(--main);
    }

    /* الأزرار */
    .btn-secondary, .btn-primary {
        border-radius: 40px;
        padding: 8px 28px;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-secondary {
        background: var(--light);
        border-color: var(--light);
        color: var(--main-dark);
    }
    .btn-secondary:hover {
        background: var(--main);
        border-color: var(--main);
        color: white;
        transform: translateY(-2px);
    }
    .btn-primary {
        background: var(--main);
        border-color: var(--main);
        color: white;
    }
    .btn-primary:hover {
        background: var(--main-dark);
        transform: translateY(-2px);
    }

    /* بطاقة إعدادات الدرس المباشر */
    .live-settings-card {
        background: rgba(166,197,215,0.1);
        border-radius: 28px;
        border: 1px solid rgba(166,197,215,0.4);
        margin-top: 1rem;
        overflow: hidden;
    }
    .live-settings-card .card-header {
        background: linear-gradient(135deg, #17a2b8, #6c757d);
        padding: 0.8rem 1.2rem;
        border-bottom: none;
    }
    .live-settings-card .card-header h5 {
        font-weight: 700;
        color: white;
    }

    /* ملاحظات صغيرة */
    .text-success {
        font-size: 0.8rem;
        color: var(--main) !important;
    }
    hr {
        background: linear-gradient(90deg, transparent, var(--light), transparent);
        height: 1px;
        border: none;
        margin: 1.5rem 0;
    }
    @media (max-width: 768px) {
        .edit-card .card-body {
            padding: 1.2rem;
        }
        .btn-secondary, .btn-primary {
            width: 100%;
            margin-top: 0.5rem;
        }
        .text-end {
            text-align: center !important;
        }
    }
</style>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="edit-card card">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-edit"></i> {{ __('messages.edit_lesson') }}: 
                    <span style="background: linear-gradient(135deg, var(--main), var(--light)); -webkit-background-clip: text; background-clip: text; color: transparent;">
                        {{ LaravelLocalization::getCurrentLocale() == 'ar' ? $lesson->title_ar : $lesson->title_en }}
                    </span>
                </h4>
            </div>
            
            <div class="card-body">
                <form action="{{ route('courses.lessons.update', [$course->id, $lesson->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="title_ar" class="form-label">{{ __('messages.lesson_title_ar') }} *</label>
                            <input type="text" name="title_ar" id="title_ar" class="form-control @error('title_ar') is-invalid @enderror" value="{{ old('title_ar', $lesson->title_ar) }}" required>
                            @error('title_ar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="title_en" class="form-label">{{ __('messages.lesson_title_en') }} *</label>
                            <input type="text" name="title_en" id="title_en" class="form-control @error('title_en') is-invalid @enderror" value="{{ old('title_en', $lesson->title_en) }}" required>
                            @error('title_en')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="video_url" class="form-label">{{ __('messages.video_url') }}</label>
                        <input type="url" name="video_url" id="video_url" class="form-control @error('video_url') is-invalid @enderror" value="{{ old('video_url', $lesson->video_url) }}" placeholder="https://www.youtube.com/watch?v=...">
                        @if($lesson->video_url)
                            <small class="text-success mt-1 d-block"><i class="fas fa-check-circle"></i> {{ __('messages.current_url') }}: {{ Str::limit($lesson->video_url, 50) }}</small>
                        @endif
                        @error('video_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="file_url" class="form-label">{{ __('messages.file_url') }}</label>
                        <input type="url" name="file_url" id="file_url" class="form-control @error('file_url') is-invalid @enderror" value="{{ old('file_url', $lesson->file_url) }}" placeholder="https://...">
                        @if($lesson->file_url)
                            <small class="text-success mt-1 d-block"><i class="fas fa-check-circle"></i> {{ __('messages.current_url') }}: {{ Str::limit($lesson->file_url, 50) }}</small>
                        @endif
                        @error('file_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="order" class="form-label">{{ __('messages.lesson_order') }}</label>
                            <input type="number" name="order" id="order" class="form-control @error('order') is-invalid @enderror" value="{{ old('order', $lesson->order) }}" min="0">
                            @error('order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="form-check mt-4 pt-2">
                                <input type="checkbox" name="is_free_lesson" id="is_free_lesson" class="form-check-input" value="1" {{ old('is_free_lesson', $lesson->is_free_lesson) ? 'checked' : '' }}>
                                <label for="is_free_lesson" class="form-check-label fw-semibold" style="color: var(--main-dark);">
                                    <i class="fas fa-gift" style="color: var(--yellow);"></i> {{ __('messages.free_lesson_checkbox') }}
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- بطاقة إعدادات الدرس المباشر (محسنة بنفس الهوية) -->
                    <div class="live-settings-card card mt-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-video"></i> {{ __('messages.live_lesson_settings') }}
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="form-check mb-3">
                                <input type="checkbox" name="is_live" id="is_live" class="form-check-input" value="1" {{ old('is_live', $lesson->is_live) ? 'checked' : '' }}>
                                <label for="is_live" class="form-check-label fw-semibold">
                                    <i class="fas fa-broadcast-tower" style="color: #17a2b8;"></i> {{ __('messages.is_live_lesson') }}
                                </label>
                            </div>
                            
                            <div class="live-fields" style="display: {{ old('is_live', $lesson->is_live) ? 'block' : 'none' }};">
                                <div class="mb-3">
                                    <label for="live_platform" class="form-label">{{ __('messages.live_platform') }}</label>
                                    <select name="live_platform" id="live_platform" class="form-select">
                                        <option value="zoom" {{ old('live_platform', $lesson->live_platform) == 'zoom' ? 'selected' : '' }}>Zoom</option>
                                        <option value="google_meet" {{ old('live_platform', $lesson->live_platform) == 'google_meet' ? 'selected' : '' }}>Google Meet</option>
                                        <option value="youtube_live" {{ old('live_platform', $lesson->live_platform) == 'youtube_live' ? 'selected' : '' }}>YouTube Live</option>
                                        <option value="other" {{ old('live_platform', $lesson->live_platform) == 'other' ? 'selected' : '' }}>أخرى</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="live_join_url" class="form-label">{{ __('messages.live_join_url') }}</label>
                                    <input type="url" name="live_join_url" id="live_join_url" class="form-control" 
                                           value="{{ old('live_join_url', $lesson->live_join_url) }}" 
                                           placeholder="https://zoom.us/j/...">
                                    <small class="text-muted">{{ __('messages.live_join_url_help') }}</small>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="live_start_time" class="form-label">{{ __('messages.live_start_time') }}</label>
                                        <input type="datetime-local" name="live_start_time" id="live_start_time" class="form-control" 
                                               value="{{ old('live_start_time', $lesson->live_start_time ? $lesson->live_start_time->format('Y-m-d\TH:i') : '') }}">
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="live_duration" class="form-label">{{ __('messages.live_duration') }}</label>
                                        <input type="number" name="live_duration" id="live_duration" class="form-control" 
                                               value="{{ old('live_duration', $lesson->live_duration ?? 60) }}" 
                                               placeholder="{{ __('messages.minutes') }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    <div class="text-end">
                        <a href="{{ route('courses.lessons.index', $course->id) }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> {{ __('messages.cancel') }}
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> {{ __('messages.update_lesson') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // التحكم في ظهور/إخفاء حقول الدرس المباشر
    document.getElementById('is_live').addEventListener('change', function() {
        const liveFields = document.querySelector('.live-fields');
        if (liveFields) {
            liveFields.style.display = this.checked ? 'block' : 'none';
        }
    });
</script>
@endsection