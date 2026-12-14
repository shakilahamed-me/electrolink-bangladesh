@include('partials.global_font')
<style>
    * { box-sizing: border-box; }
    body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;
        font-family: var(--site-font); background: linear-gradient(135deg, #bada55, #7cb342); }
    .auth-card { width: 100%; max-width: 420px; background: #fff; border-radius: 10px; padding: 32px;
        box-shadow: 0 10px 30px rgba(0,0,0,.15); }
    h2 { margin: 0 0 8px; color: #2d2d2d; text-align: center; }
    p { margin: 0 0 20px; color: #666; text-align: center; font-size: 14px; }
    label { display: block; margin: 12px 0 6px; font-size: 14px; font-weight: 600; color: #444; }
    input { width: 100%; padding: 11px 12px; border: 1px solid #d8d8d8; border-radius: 6px; font-size: 14px; }
    input:focus { outline: none; border-color: #4f46e5; }
    button { width: 100%; margin-top: 20px; padding: 12px; border: 0; border-radius: 6px; color: #fff; font-size: 15px;
        font-weight: 600; cursor: pointer; background: linear-gradient(135deg, #4f46e5, #22c55e); }
    .msg { padding: 10px 12px; border-radius: 6px; font-size: 14px; margin-bottom: 8px; }
    .msg.ok { background: #d1f5df; color: #14633a; }
    .msg.err { background: #fde2e2; color: #a12020; }
    .back { display: block; margin-top: 18px; text-align: center; color: #4f46e5; font-size: 14px; text-decoration: none; }
</style>
