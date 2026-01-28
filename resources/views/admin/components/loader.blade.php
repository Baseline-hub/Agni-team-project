<div id="global-loader" class="loader-overlay">
  <div class="dots-loader">
    <span></span>
    <span></span>
    <span></span>
  </div>
  <div class="loading-box">
    Loading...
  </div>

</div>



<style>
  :root {
    --dot-color: #22c1c3;
  }

  .loader-overlay {
    position: fixed;
    inset: 0;
    background: rgba(128, 128, 128, 0.9);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 22px;
    z-index: 9999;

    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s ease;
  }

  .loader-overlay.active {
    opacity: 1;
    pointer-events: all;
  }

  .dots-loader {
    display: flex;
    gap: 22px;
  }

  .dots-loader span {
    width: 28px;
    height: 28px;
    background-color: var(--dot-color);
    border-radius: 50%;
    animation: bounce 1.4s infinite ease-in-out both;
  }

  .dots-loader span:nth-child(1) {
    animation-delay: 0s;
  }

  .dots-loader span:nth-child(2) {
    animation-delay: 0.2s;
  }

  .dots-loader span:nth-child(3) {
    animation-delay: 0.4s;
  }

  .loading-box {
    background: #ffffff;
    padding: 18px 70px;
    min-width: 320px;
    text-align: center;
    border-radius: 14px;
    font-size: 18px;
    font-weight: 500;
    color: #333;
  }

  @keyframes bounce {

    0%,
    80%,
    100% {
      transform: scale(0);
    }

    40% {
      transform: scale(1);
    }
  }
</style>

<script>
  function showLoader() {
    document.getElementById('global-loader').classList.add('active');
  }

  function hideLoader() {
    document.getElementById('global-loader').classList.remove('active');
  }


</script>