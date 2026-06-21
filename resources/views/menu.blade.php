<form action="{{ route('customer.order.store') }}" method="POST">
    @csrf
    <label>Nomor Ruangan / Kelas Tujuan Antar:</label>
    <input type="text" name="room_number" placeholder="Contoh: Gedung E Ruang 302" required>

    <input type="hidden" name="tenant_id" value="{{ $tenants->first()->id ?? '' }}">
    <input type="hidden" name="items[0][menu_id]" value="ID_MENU_DARI_LOOPING">
    <input type="hidden" name="items[0][quantity]" value="1">

    <button type="submit">Kirim Pesanan Ke Kantin</button>
</form>
