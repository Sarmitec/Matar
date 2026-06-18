<div id="modalOverlay" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 9999; justify-content: center; align-items: center; padding: 20px;">
    <div id="restockModal" style="background: var(--white); border-radius: var(--radius-lg); width: 100%; max-width: 520px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); animation: slideIn 0.2s ease-out;">
        <div style="padding: 25px 30px; border-bottom: 1px solid var(--border);">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; font-size: 1.2rem;" id="modalTitle"><i class="fas fa-plus-circle" style="color: var(--accent);"></i> إضافة مخزون</h3>
                <button onclick="closeRestockModal()" style="background: none; border: none; font-size: 1.3rem; cursor: pointer; color: var(--text-light);"><i class="fas fa-times"></i></button>
            </div>
        </div>

        <div style="padding: 25px 30px;">
            <div style="display: flex; align-items: center; gap: 15px; padding: 15px; background: var(--bg); border-radius: var(--radius-sm); margin-bottom: 20px;">
                <div style="font-size: 2rem;" id="modalEmoji">📦</div>
                <div>
                    <strong id="modalProductName" style="font-size: 1.05rem;"></strong>
                    <div style="font-size: 0.85rem; color: var(--text-light);" id="modalProductStock">المخزون الحالي: <strong>0</strong></div>
                </div>
            </div>

            <form id="actionForm" method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="product_id" id="modalProductId">
                <input type="hidden" name="action" id="modalAction" value="restock">

                <div class="form-group">
                    <label id="modalQtyLabel" for="quantityInput">الكمية المضافة</label>
                    <input type="number" id="quantityInput" name="quantity" min="1" required placeholder="أدخل الكمية..."
                           style="padding: 12px 18px; font-size: 1rem; border: 2px solid var(--border); border-radius: var(--radius-sm); width: 100%; font-family: 'Tajawal', sans-serif;">
                    <p class="form-text">الكمية المقترحة: <strong id="suggestedQty" style="color: var(--accent); cursor: pointer;" onclick="document.getElementById('quantityInput').value=this.textContent">—</strong></p>
                </div>

                <div class="form-group">
                    <label for="modalNotes">ملاحظات</label>
                    <textarea id="modalNotes" name="notes" rows="3" placeholder="سبب الإضافة (مثال: إضافة من المورد، مرتجع، إلخ)..."
                              style="padding: 12px 18px; font-size: 0.95rem; border: 2px solid var(--border); border-radius: var(--radius-sm); width: 100%; font-family: 'Tajawal', sans-serif; resize: vertical;"></textarea>
                </div>
            </form>
        </div>

        <div style="padding: 15px 30px; border-top: 1px solid var(--border); display: flex; gap: 10px; justify-content: flex-end;">
            <button type="button" onclick="closeRestockModal()" class="btn btn-outline">إلغاء</button>
            <button type="button" id="modalSubmitBtn" class="btn btn-primary">إضافة للمخزون</button>
        </div>
    </div>
</div>

<style>
@keyframes slideIn {
    from { opacity: 0; transform: translateY(-30px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
