const form = document.getElementById('subForm');
const msg = document.getElementById('msg');
const frame = document.getElementById('frame');
const btn = document.getElementById('payBtn');
 
form.addEventListener('submit', async (e) => {
  e.preventDefault();
  msg.textContent = 'Please wait...';
  btn.disabled = true;
  try {
    const res = await fetch('create_payment.php', {
      method: 'POST',
      body: new FormData(form),
    });
    const data = await res.json();

    if (data.ok) {
      frame.src = data.link;
      frame.style.display = 'block';
      msg.textContent = '';
    } 
    else {
      msg.textContent = data.message;
        btn.disabled = false;

    }

} catch (err) {
  btn.disabled = false;
  btn.textContent = 'Pay Now';
  msg.textContent = 'Network error';
}
});