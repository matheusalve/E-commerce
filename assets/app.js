const $ = (s) => document.querySelector(s);
const brl = (v) => Number(v).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

async function cart(action = 'get', id = 0, qty = 0) {
  const res = await fetch('api/cart.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ action, id, qty }),
  });
  render(await res.json());
}

function render(c) {
  $('#cartCount').textContent = c.count;
  $('#cartTotal').textContent = brl(c.total);
  $('#checkoutBtn').classList.toggle('disabled', !c.items.length);
  $('#cartBody').innerHTML = c.items.length
    ? c.items.map((i) => `
      <div class="item">
        <div><strong>${esc(i.name)}</strong><br><small>${brl(i.price)}</small></div>
        <div class="qty">
          <button data-set="${i.id}" data-qty="${i.qty - 1}" aria-label="Diminuir">−</button>
          <span>${i.qty}</span>
          <button data-set="${i.id}" data-qty="${i.qty + 1}" aria-label="Aumentar">+</button>
        </div>
      </div>`).join('')
    : '<p class="empty">Seu carrinho está vazio.</p>';
}

const toggle = (open) => {
  $('#drawer').classList.toggle('open', open);
  $('#overlay').classList.toggle('open', open);
};

document.addEventListener('click', (e) => {
  const add = e.target.closest('[data-add]');
  const set = e.target.closest('[data-set]');
  if (add) { cart('add', +add.dataset.add).then(() => toggle(true)); }
  if (set) { cart('set', +set.dataset.set, +set.dataset.qty); }
});
$('#openCart').onclick = () => toggle(true);
$('#closeCart').onclick = $('#overlay').onclick = () => toggle(false);
document.addEventListener('keydown', (e) => e.key === 'Escape' && toggle(false));
cart();
