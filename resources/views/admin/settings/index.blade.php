@extends('admin.layout', ['title' => 'Settings'])
@section('content')
<div class="flex justify-end mb-3"><a href="{{ route('admin.settings.backup') }}" class="px-4 py-2 bg-emerald-700 rounded text-sm">⬇ Download Backup DB</a></div>
<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">@csrf
    <div class="grid md:grid-cols-2 gap-4">
        <div class="bg-surface-100 border border-white/5 p-4 rounded-xl space-y-3">
            <h3 class="font-semibold">Identitas Website</h3>
            <div><label class="text-xs uppercase text-slate-400">Nama Website</label><input name="site_name" value="{{ $settings['site_name'] ?? '' }}" class="w-full bg-surface-200 rounded p-2"></div>
            <div><label class="text-xs uppercase text-slate-400">Tagline</label><input name="site_tagline" value="{{ $settings['site_tagline'] ?? '' }}" class="w-full bg-surface-200 rounded p-2"></div>
            <div><label class="text-xs uppercase text-slate-400">Deskripsi (SEO)</label><textarea name="site_description" rows="2" class="w-full bg-surface-200 rounded p-2">{{ $settings['site_description'] ?? '' }}</textarea></div>
            <div><label class="text-xs uppercase text-slate-400">Keywords</label><input name="site_keywords" value="{{ $settings['site_keywords'] ?? '' }}" class="w-full bg-surface-200 rounded p-2"></div>
            <div><label class="text-xs uppercase text-slate-400">Warna Tema</label><input type="color" name="theme_color" value="{{ $settings['theme_color'] ?? '#7c3aed' }}" class="w-20 h-10"></div>
            <div><label class="text-xs uppercase text-slate-400">Logo</label>
                @if(!empty($settings['site_logo']))<img src="{{ asset('storage/'.$settings['site_logo']) }}" class="h-12 my-2">@endif
                <input type="file" name="site_logo" class="block text-sm">
            </div>
            <div><label class="text-xs uppercase text-slate-400">Favicon</label><input type="file" name="site_favicon" class="block text-sm"></div>
            <div><label class="text-xs uppercase text-slate-400">Footer Text (HTML)</label><textarea name="footer_text" rows="2" class="w-full bg-surface-200 rounded p-2">{{ $settings['footer_text'] ?? '' }}</textarea></div>
        </div>

        <div class="bg-surface-100 border border-white/5 p-4 rounded-xl space-y-3">
            <h3 class="font-semibold">Mode & Email</h3>
            <label class="flex items-center gap-2"><input type="checkbox" name="maintenance_mode" value="1" @checked(filter_var($settings['maintenance_mode']??false, FILTER_VALIDATE_BOOLEAN))> Maintenance Mode</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="comment_moderation" value="1" @checked(filter_var($settings['comment_moderation']??false, FILTER_VALIDATE_BOOLEAN))> Moderasi Komentar</label>
            <div><label class="text-xs uppercase text-slate-400">SMTP Host</label><input name="smtp_host" value="{{ $settings['smtp_host'] ?? '' }}" class="w-full bg-surface-200 rounded p-2"></div>
            <div class="grid grid-cols-2 gap-2"><div><label class="text-xs uppercase text-slate-400">Port</label><input name="smtp_port" value="{{ $settings['smtp_port'] ?? '' }}" class="w-full bg-surface-200 rounded p-2"></div><div><label class="text-xs uppercase text-slate-400">From</label><input name="smtp_from" value="{{ $settings['smtp_from'] ?? '' }}" class="w-full bg-surface-200 rounded p-2"></div></div>
            <div class="grid grid-cols-2 gap-2"><div><label class="text-xs uppercase text-slate-400">User</label><input name="smtp_user" value="{{ $settings['smtp_user'] ?? '' }}" class="w-full bg-surface-200 rounded p-2"></div><div><label class="text-xs uppercase text-slate-400">Password</label><input type="password" name="smtp_pass" value="{{ $settings['smtp_pass'] ?? '' }}" class="w-full bg-surface-200 rounded p-2"></div></div>

            <h3 class="font-semibold mt-4">Sosial Media</h3>
            <input name="social_facebook" value="{{ $settings['social_facebook'] ?? '' }}" placeholder="Facebook URL" class="w-full bg-surface-200 rounded p-2">
            <input name="social_twitter" value="{{ $settings['social_twitter'] ?? '' }}" placeholder="X / Twitter URL" class="w-full bg-surface-200 rounded p-2">
            <input name="social_instagram" value="{{ $settings['social_instagram'] ?? '' }}" placeholder="Instagram URL" class="w-full bg-surface-200 rounded p-2">
            <input name="social_youtube" value="{{ $settings['social_youtube'] ?? '' }}" placeholder="YouTube URL" class="w-full bg-surface-200 rounded p-2">
        </div>
    </div>

    <button class="px-6 py-2 bg-brand-600 rounded font-semibold">Simpan Pengaturan</button>
</form>
@endsection
