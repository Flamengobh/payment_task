function esc(v) {
  const d = document.createElement('div');
  d.textContent = v ?? '';
  return d.innerHTML;
}
const modalEl = document.getElementById('detailsModal');
const modal = new bootstrap.Modal(modalEl);
const body = document.getElementById('modalBody');

document.querySelectorAll('.view-btn').forEach(btn => {
  btn.addEventListener('click', async () => {
    const id = btn.dataset.id;
    body.textContent = 'Loading...';
    modal.show();

const response = await fetch('payment_details.php?id=' + id);
const data = await response.json();

if (!data.ok) { body.textContent = data.message; return; }
const payment= data.db.payment;
const transaction= data.db.transactions[0];
const gwTran = data.gateway.transaction?.at(-1);

let trxHtml = '<p>No transaction recorded.</p>';
let gwHtml = '<p>No gateway response recorded.</p>';

if (transaction) {
  trxHtml = `
    <p>Message: ${esc(transaction.response_message)}</p>
    <p>rrn: ${esc(transaction.rrn)}</p>
    <p>Authorization code: ${esc(transaction.authorization_code)}</p>
    <p>Last 4 digits: ${esc(transaction.card_last_digits)}</p>
    <p>Payment date: ${esc(transaction.payment_date)}</p>
`;}

if (data.gateway) {
  gwHtml = `
    <p>Message: ${esc(gwTran?.response_message)}</p>
    <p>rrn: ${esc(gwTran?.rrn)}</p>
    <p>Amount Paid: ${esc(data.gateway.payment.amount_paid)}</p>
    <p>Status: ${esc(data.gateway.payment.status)}</p>
    <p>Payment date: ${esc(gwTran?.payment_date)}</p>
  `;
}

body.innerHTML = `
  <h6>Payment (database)</h6>
  <p>Code: ${payment.code}</p>
    <p>Amount: ${payment.amount} ${payment.currency}</p>
    <p>Status: ${payment.status}</p>
    <p>Customer: ${esc(payment.name)}</p>
     <p>Mobile: ${payment.mobile}</p>
    <p>Email: ${esc(payment.email)}</p>

    <hr>
    <h6>Transactions (database)</h6>
  ${trxHtml}
      
  <hr>
    <h6>Gateway (API)</h6>
  ${gwHtml}
`; 
  




});
});