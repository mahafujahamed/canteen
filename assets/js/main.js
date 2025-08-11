// assets/js/main.js
document.addEventListener('DOMContentLoaded', function () {
  // Order modal open
  document.querySelectorAll('.order-btn').forEach(btn=>{
    btn.addEventListener('click', (e)=>{
      const id = btn.dataset.foodId;
      const name = btn.dataset.foodName;
      const price = btn.dataset.foodPrice;
      const modal = document.getElementById('orderModal');
      modal.style.display = 'flex';
      document.getElementById('food_name').textContent = name;
      document.getElementById('food_id').value = id;
      document.getElementById('qty').value = 1;
      document.getElementById('customer_name').focus();
      document.getElementById('price_preview').textContent = price;
    });
  });

  // Close modal
  document.getElementById('orderModalClose')?.addEventListener('click', ()=>{
    document.getElementById('orderModal').style.display = 'none';
  });

  // Submit order with fetch
  const orderForm = document.getElementById('orderForm');
  if(orderForm){
    orderForm.addEventListener('submit', async (ev)=>{
      ev.preventDefault();
      const btn = orderForm.querySelector('button[type="submit"]');
      btn.disabled = true; btn.textContent = 'Placing...';
      const formData = new FormData(orderForm);
      try{
        const res = await fetch(orderForm.action, { method:'POST', body: formData });
        const data = await res.json();
        if(data.success){
          // redirect to order status page with token
          window.location.href = `${window.location.origin}${orderForm.dataset.base}/order_status.php?token=${encodeURIComponent(data.token)}`;
        } else {
          alert(data.message || 'Order failed');
          btn.disabled = false; btn.textContent = 'Place Order';
        }
      }catch(err){
        alert('Request failed');
        btn.disabled = false; btn.textContent = 'Place Order';
      }
    });
  }

  // Order status polling & notification (on order_status.php)
  const statusTokenEl = document.getElementById('order_token');
  if(statusTokenEl){
    const token = statusTokenEl.value;
    const apiUrl = `${window.location.origin}${statusTokenEl.dataset.base}/api_order_status.php?token=${encodeURIComponent(token)}`;
    let lastStatus = null;

    // ask notification permission
    if("Notification" in window && Notification.permission === "default"){
      Notification.requestPermission();
    }

    async function poll(){
      try{
        const r = await fetch(apiUrl);
        const j = await r.json();
        if(j.success){
          const st = j.status;
          document.getElementById('status_display').textContent = st;
          document.getElementById('status_pill').className = 'status-pill status-' + st.replace(/\s+/g,'');
          document.getElementById('pickup_time_display').textContent = j.pickup_time;
          if(lastStatus && lastStatus !== st){
            // show notification when status becomes Ready
            if(st === 'Ready') {
              if("Notification" in window && Notification.permission === "granted"){
                new Notification('Order Ready', { body: 'Your order is ready for pickup!' });
              } else {
                alert('Your order is ready for pickup!');
              }
            }
          }
          lastStatus = st;
        } else {
          console.log('order not found');
        }
      }catch(err){
        console.log('poll err', err);
      }
    }
    // initial poll + interval
    poll();
    setInterval(poll, 8000);
  }

});
