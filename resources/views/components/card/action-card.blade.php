<div class="bg-white rounded-xl p-6 shadow-md flex items-center space-x-4 hover:shadow-lg transition-shadow">
    <div class="{{ $iconBg }} p-3 rounded-full">
        <i class="{{ $icon }} text-xl"></i>
    </div>
    <div>
        <a href="{{ $href }}" class="text-lg font-bold text-gray-800 hover:underline">
            {{ $title }}
        </a>
        <p class="text-gray-600">{{ $description }}</p>
    </div>
</div>