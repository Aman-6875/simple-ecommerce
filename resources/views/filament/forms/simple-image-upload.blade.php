<div x-data="{ uploading: false, progress: 0 }" x-on:livewire-upload-start="uploading = true" x-on:livewire-upload-finish="uploading = false" x-on:livewire-upload-error="uploading = false" x-on:livewire-upload-progress="progress = $event.detail.progress">
    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">
        {{ $getLabel() }}
    </label>

    <input
        type="file"
        wire:model.live="{{ $getStatePath() }}"
        accept="image/*"
        class="mt-1 block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
    />

    <div x-show="uploading" class="mt-2">
        <div class="w-full bg-gray-200 rounded-full h-2.5">
            <div class="bg-blue-600 h-2.5 rounded-full" :style="`width: ${progress}%`"></div>
        </div>
    </div>

    @if($getCurrentImage())
        <div style="margin-top: 8px;">
            <p class="text-xs text-gray-500 mb-1">Current Image:</p>
            <img src="{{ Storage::url($getCurrentImage()) }}"
                 alt="Current {{ $getLabel() }}"
                 style="width: 50px; height: 50px; object-fit: contain; border: 1px solid #e5e7eb; border-radius: 4px; padding: 4px; background: white;">
        </div>
    @endif
</div>
