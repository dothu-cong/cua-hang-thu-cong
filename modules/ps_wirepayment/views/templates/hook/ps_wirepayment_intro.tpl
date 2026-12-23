
<style>
.bank-list {
  border: 1px solid #ddd;
  border-radius: 9px;
  padding: 15px;
  margin: 15px 0;
}
.bank-option {
  display: block;
  border: 1px solid #ddd;
  border-radius: 7px;
  margin: 9px 0;
  overflow: hidden;
  cursor: pointer;
}
.bank-option input {
  display: none;
}
.bank-title {
  display: flex;
  align-items: center;
  min-height: 58px;
  padding: 10px 14px;
  gap: 15px;
  font-weight: bold;
}
.bank-title img {
  width: 115px;
  height: 42px;
  object-fit: contain;
}
.bank-info {
  display: none;
  padding: 15px;
  background: #f8f9fa;
  border-top: 1px solid #ddd;
}
.bank-option input:checked ~ .bank-info {
  display: block;
}
.bank-option input:checked ~ .bank-title {
  background: #eef6ff;
  border-left: 4px solid #1683c5;
}
.bank-qr {
  display: block;
  width: 230px;
  max-width: 100%;
  margin: 15px auto 0;
}
</style>

<div class="bank-list">
  <strong>Chọn ngân hàng thanh toán</strong>

  <label class="bank-option">
    <input type="radio" name="selected_bank" checked>
    <span class="bank-title">
      <img src="https://cdn.vietqr.io/img/VCB.png" alt="Vietcombank">
    </span>
    <div class="bank-info">
      <div><b>Ngân hàng:</b> Vietcombank</div>
      <div><b>Chủ tài khoản:</b> NGUYEN VAN A</div>
      <div><b>Số tài khoản:</b> 0000000000</div>
      <div><b>Chi nhánh:</b> TP. Hồ Chí Minh</div>
      <img class="bank-qr"
        src="https://img.vietqr.io/image/970436-0000000000-compact2.png?accountName=NGUYEN%20VAN%20A&addInfo=THANH%20TOAN%20DON%20HANG"
        alt="QR Vietcombank">
    </div>
  </label>

  <label class="bank-option">
    <input type="radio" name="selected_bank">
    <span class="bank-title">
      <img src="https://cdn.vietqr.io/img/MBB.png" alt="MB Bank">
    </span>
    <div class="bank-info">
      <div><b>Ngân hàng:</b> MB Bank</div>
      <div><b>Chủ tài khoản:</b> NGUYEN VAN A</div>
      <div><b>Số tài khoản:</b> 0000000001</div>
      <div><b>Chi nhánh:</b> TP. Hồ Chí Minh</div>
      <img class="bank-qr"
        src="https://img.vietqr.io/image/970422-0000000001-compact2.png?accountName=NGUYEN%20VAN%20A&addInfo=THANH%20TOAN%20DON%20HANG"
        alt="QR MB Bank">
    </div>
  </label>

  <label class="bank-option">
    <input type="radio" name="selected_bank">
    <span class="bank-title">
      <img src="https://cdn.vietqr.io/img/ICB.png" alt="VietinBank">
    </span>
    <div class="bank-info">
      <div><b>Ngân hàng:</b> VietinBank</div>
      <div><b>Chủ tài khoản:</b> NGUYEN VAN A</div>
      <div><b>Số tài khoản:</b> 0000000002</div>
      <div><b>Chi nhánh:</b> TP. Hồ Chí Minh</div>
      <img class="bank-qr"
        src="https://img.vietqr.io/image/970415-0000000002-compact2.png?accountName=NGUYEN%20VAN%20A&addInfo=THANH%20TOAN%20DON%20HANG"
        alt="QR VietinBank">
    </div>
  </label>

  <label class="bank-option">
    <input type="radio" name="selected_bank">
    <span class="bank-title">
      <img src="https://cdn.vietqr.io/img/VPB.png" alt="VPBank">
    </span>
    <div class="bank-info">
      <div><b>Ngân hàng:</b> VPBank</div>
      <div><b>Chủ tài khoản:</b> NGUYEN VAN A</div>
      <div><b>Số tài khoản:</b> 0000000003</div>
      <div><b>Chi nhánh:</b> TP. Hồ Chí Minh</div>
      <img class="bank-qr"
        src="https://img.vietqr.io/image/970432-0000000003-compact2.png?accountName=NGUYEN%20VAN%20A&addInfo=THANH%20TOAN%20DON%20HANG"
        alt="QR VPBank">
    </div>
  </label>
</div>
