<div class="h-72">
    <canvas id="{{ $id }}"></canvas>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById("{{ $id }}").getContext('2d');
    new Chart(ctx, {
        type: "{{ $type ?? 'bar' }}",
        data: {
            labels: {!! json_encode($labels ?? []) !!},
            datasets: {!! json_encode($datasets ?? []) !!}
        },
        options: {!! json_encode($options ?? ['responsive' => true, 'maintainAspectRatio' => false]) !!}
    });
});
</script>
@endpush
