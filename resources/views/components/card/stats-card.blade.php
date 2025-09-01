<div class="bg-white rounded-xl p-6 shadow-md hover:shadow-lg transition-shadow">
    <div class="flex items-center space-x-4">
        <div class="{{ $iconBg }} p-3 rounded-full">
            <i class="{{ $icon }} text-xl"></i>
        </div>
        <div>
            <p class="text-gray-600 text-sm">{{ $label }}</p>
            <h3 class="text-2xl font-bold text-gray-800">
                {{ $value }} <span class="{{ $trendClass }} text-sm">{{ $trend }}</span>
            </h3>
        </div>
    </div>
</div>