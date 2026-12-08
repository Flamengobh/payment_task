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

body.innerHTML = `
  <h6>Payment (database)</h6>
  <p>Code: ${payment.code}</p>
    <p>Amount: ${payment.amount} ${payment.currency}</p>
    <p>Status: ${payment.status}</p>
    <p>Customer: ${esc(payment.name)}</p>
     <p>Mobile: ${payment.mobile}</p>
    <p>Email: ${esc(payment.email)}</p>

    <hr>
`;  });
});