<section class="bg-blue-600 text-white rounded-xl p-6 mb-6 flex justify-between items-center">
    <div>
        @if(auth()->check())
            <h2 class="text-2xl font-bold mb-2">
                Selamat Datang, {{ auth()->user()->nama ?? auth()->user()->name }}!
            </h2>
        @else
            <h2 class="text-2xl font-bold mb-2">Selamat Datang, Guest!</h2>
        @endif
        <p class="text-blue-100" id="current-date">{{ now()->isoFormat('dddd, D MMMM Y') }}</p>
        <p class="text-blue-100 text-lg font-semibold" id="current-time">{{ now()->format('H:i:s') }}</p>
    </div>
</section>

<script>
function updateDateTime() {
    const now = new Date();
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const formattedDate = now.toLocaleDateString('id-ID', options);
    const formattedTime = now.toLocaleTimeString('id-ID', {
        hour: '2-digit', minute: '2-digit', second: '2-digit'
    });
    document.getElementById('current-date').textContent = formattedDate;
    document.getElementById('current-time').textContent = formattedTime;
}
setInterval(updateDateTime, 1000);
updateDateTime();
</script>