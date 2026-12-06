@extends('layouts.admin')

@section('title', 'My Profile')

@section('content')
<div class="page" style="opacity: 1; transform: none;">
    
    <!-- Page Header -->
    <div class="section-header mb-4">
        <h2 style="margin:0;">My Profile</h2>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="toast-container" style="position:relative; top:auto; left:auto; right:auto; transform:none; pointer-events:auto; margin-bottom: 16px;">
            <div class="toast toast-success show">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <!-- Update Details Form -->
    <div class="section mb-4">
        <div class="text-center mb-3">
            <div style="position: relative; display: inline-block;">
                <div class="avatar" style="width: 100px; height: 100px; font-size: 2rem; overflow: hidden; border: 3px solid var(--primary);">
                    @if(Auth::user()->profile_image)
                        <!-- ✅ FIX 1: 'storage/' hata kar sirf asset() use kiya kyunki ab public folder mein save ho raha hai -->
                        <img src="{{ asset(Auth::user()->profile_image) }}" id="previewImg" style="width:100%; height:100%; object-fit:cover; display:block;">
                    @else
                        <span id="previewText">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                    @endif
                </div>
                
                <label for="imageUpload" class="btn btn-primary btn-sm" style="position: absolute; bottom: 0; right: -10px; border-radius: 50%; width: 34px; height: 34px; padding: 0; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-camera" style="font-size: 14px;"></i>
                </label>
            </div>
            <p class="text-muted mt-2" style="font-size: 0.75rem;">Max size: 2MB (JPG, PNG)</p>
        </div>

        <div class="section-header mb-3">
            <span class="section-title">Account Details</span>
        </div>

        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
            @csrf
            @method('PUT')

            <input type="file" name="profile_image" id="imageUpload" class="hidden" accept="image/*" style="display: none;">

            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-input" value="{{ Auth::user()->name }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-input" value="{{ Auth::user()->email }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Account Role</label>
                <input type="text" class="form-input" value="{{ ucfirst(Auth::user()->role) }}" disabled style="background: var(--bg-subtle); color: var(--text-muted);">
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-full">
                <i class="fas fa-save"></i> Save Changes
            </button>
        </form>
    </div>

    <!-- Change Password Section -->
    <div class="section mb-4">
        <div class="section-header mb-3">
            <span class="section-title">Change Password</span>
        </div>
        
        <p class="text-muted mb-3" style="font-size: 0.8125rem;">Leave blank if you don't want to change the password.</p>
        
        <form action="{{ route('admin.profile.update') }}" method="POST">
            @csrf
            @method('PUT')
            
            <input type="hidden" name="name" value="{{ Auth::user()->name }}">
            <input type="hidden" name="email" value="{{ Auth::user()->email }}">

            <div class="form-group">
                <label class="form-label">Current Password</label>
                <input type="password" name="current_password" class="form-input" autocomplete="current-password">
            </div>

            <div class="form-group">
                <label class="form-label">New Password</label>
                <input type="password" name="new_password" class="form-input" autocomplete="new-password">
            </div>

            <div class="form-group">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="new_password_confirmation" class="form-input" autocomplete="new-password">
            </div>
            
            <button type="submit" class="btn btn-secondary btn-lg btn-full">
                <i class="fas fa-lock"></i> Update Password
            </button>
        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
    // ✅ FIX 2: JS ko bhi update kiya taaki purani image ho toh bhi nayi preview aaye
    document.getElementById('imageUpload').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Agar pehle se img tag nahi hai toh bana do
                let previewImg = document.getElementById('previewImg');
                const previewText = document.getElementById('previewText');
                
                if(!previewImg) {
                    previewImg = document.createElement('img');
                    previewImg.id = 'previewImg';
                    previewImg.style.cssText = 'width:100%; height:100%; object-fit:cover; display:block;';
                    const avatarDiv = document.querySelector('.avatar');
                    avatarDiv.insertBefore(previewImg, avatarDiv.firstChild);
                }
                
                previewImg.src = e.target.result;
                previewImg.style.display = 'block';
                
                if(previewText) {
                    previewText.style.display = 'none';
                }
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush