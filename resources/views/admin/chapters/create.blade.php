@extends('admin.layouts.admin')

@section('page_title', 'Upload Chapter')

@section('content')
<div class="max-w-4xl mx-auto">
    <form action="{{ route('admin.chapters.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        
        <div class="bg-[#0f0f0f] p-8 rounded-3xl border border-white/5 space-y-6">
            <h4 class="text-white font-bold text-lg mb-6">Chapter Details</h4>
            
            <div class="space-y-2">
                <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">Select Manga</label>
                <select name="comic_id" required class="w-full bg-[#1a1a1a] border border-white/10 rounded-2xl px-5 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition-all">
                    <option value="">-- Choose Manga --</option>
                    @foreach($mangas as $manga)
                        <option value="{{ $manga->id }}">{{ $manga->title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">Chapter Number</label>
                    <input type="text" name="chapter_number" required placeholder="e.g. 1, 2.5, 10" class="w-full bg-[#1a1a1a] border border-white/10 rounded-2xl px-5 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition-all">
                </div>
                
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">Chapter Title (Optional)</label>
                    <input type="text" name="title" placeholder="e.g. The Beginning" class="w-full bg-[#1a1a1a] border border-white/10 rounded-2xl px-5 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition-all">
                </div>
            </div>

            <div class="space-y-6">
                <div class="flex items-center justify-between">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-widest">Upload Method</label>
                    <div class="flex bg-[#1a1a1a] p-1 rounded-xl border border-white/5">
                        <button type="button" onclick="setUploadMethod('individual')" id="btn_individual" class="px-4 py-1.5 rounded-lg text-[10px] font-bold uppercase tracking-widest transition-all bg-purple-600 text-white">Individual Images</button>
                        <button type="button" onclick="setUploadMethod('zip')" id="btn_zip" class="px-4 py-1.5 rounded-lg text-[10px] font-bold uppercase tracking-widest transition-all text-gray-500 hover:text-gray-300">ZIP Archive</button>
                    </div>
                </div>

                <!-- Individual Upload -->
                <div id="individual_upload" class="p-8 bg-[#1a1a1a] border-2 border-dashed border-white/10 rounded-3xl text-center space-y-4">
                    <div class="w-16 h-16 bg-purple-600/10 rounded-full flex items-center justify-center mx-auto mb-2 text-purple-500">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    </div>
                    <div class="space-y-1">
                        <h5 class="text-white font-bold text-sm">Upload Manga Pages</h5>
                        <p class="text-gray-500 text-[10px]">Images will be sorted by their filename alphabetically.</p>
                    </div>
                    <input type="file" name="pages[]" multiple class="hidden" id="pages_input">
                    <button type="button" onclick="document.getElementById('pages_input').click()" class="px-6 py-2 bg-white/5 hover:bg-white/10 text-white rounded-xl text-xs font-bold border border-white/10 transition-all">
                        Select Images
                    </button>
                    <div id="file_list" class="text-[10px] text-purple-400 mt-4 h-4"></div>
                </div>

                <!-- ZIP Upload -->
                <div id="zip_upload" class="hidden p-8 bg-[#1a1a1a] border-2 border-dashed border-white/10 rounded-3xl text-center space-y-4">
                    <div class="w-16 h-16 bg-pink-600/10 rounded-full flex items-center justify-center mx-auto mb-2 text-pink-500">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                    </div>
                    <div class="space-y-1">
                        <h5 class="text-white font-bold text-sm">Upload ZIP Archive</h5>
                        <p class="text-gray-500 text-[10px]">Recommended for large chapters. Max 50MB.</p>
                    </div>
                    <input type="file" name="zip_file" class="hidden" id="zip_input" accept=".zip">
                    <button type="button" onclick="document.getElementById('zip_input').click()" class="px-6 py-2 bg-white/5 hover:bg-white/10 text-white rounded-xl text-xs font-bold border border-white/10 transition-all">
                        Select ZIP File
                    </button>
                    <div id="zip_file_name" class="text-[10px] text-pink-400 mt-4 h-4"></div>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.chapters.index') }}" class="px-8 py-4 bg-white/5 hover:bg-white/10 text-white rounded-2xl font-bold transition-all border border-white/10">
                Cancel
            </a>
            <button type="submit" class="px-12 py-4 bg-purple-600 hover:bg-purple-700 text-white rounded-2xl font-bold transition-all shadow-lg shadow-purple-500/20">
                Upload Chapter
            </button>
        </div>
    </form>
</div>

<script>
function setUploadMethod(method) {
    const individual = document.getElementById('individual_upload');
    const zip = document.getElementById('zip_upload');
    const btnInd = document.getElementById('btn_individual');
    const btnZip = document.getElementById('btn_zip');
    const pagesInput = document.getElementById('pages_input');
    const zipInput = document.getElementById('zip_input');

    if (method === 'individual') {
        individual.classList.remove('hidden');
        zip.classList.add('hidden');
        btnInd.classList.add('bg-purple-600', 'text-white');
        btnInd.classList.remove('text-gray-500', 'hover:text-gray-300');
        btnZip.classList.remove('bg-purple-600', 'text-white');
        btnZip.classList.add('text-gray-500', 'hover:text-gray-300');
        zipInput.value = '';
        document.getElementById('zip_file_name').innerText = '';
    } else {
        individual.classList.add('hidden');
        zip.classList.remove('hidden');
        btnZip.classList.add('bg-purple-600', 'text-white');
        btnZip.classList.remove('text-gray-500', 'hover:text-gray-300');
        btnInd.classList.remove('bg-purple-600', 'text-white');
        btnInd.classList.add('text-gray-500', 'hover:text-gray-300');
        pagesInput.value = '';
        document.getElementById('file_list').innerText = '';
    }
}

document.getElementById('pages_input').addEventListener('change', function() {
    const list = document.getElementById('file_list');
    list.innerText = this.files.length + ' images selected';
});

document.getElementById('zip_input').addEventListener('change', function() {
    const nameDisplay = document.getElementById('zip_file_name');
    if (this.files.length > 0) {
        nameDisplay.innerText = this.files[0].name;
    }
});
</script>
@endsection
