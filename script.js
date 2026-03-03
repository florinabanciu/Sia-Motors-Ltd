
document.addEventListener('DOMContentLoaded', function() {
  // Modal Termeni
  const termsModal = document.getElementById('termsModal');
  const termsBtn = document.getElementById('termsBtn');
  const termsClose = termsModal.querySelector('.close');

  termsBtn.addEventListener('click', function() {
    termsModal.style.display = 'block';
  });

  termsClose.addEventListener('click', function() {
    termsModal.style.display = 'none';
  });

  // Modal Tips
  const tipsModal = document.getElementById('tipsModal');
  const tipsBtn = document.getElementById('tipsBtn');
  const tipsClose = tipsModal.querySelector('.close');

  tipsBtn.addEventListener('click', function() {
    tipsModal.style.display = 'block';
  });

  tipsClose.addEventListener('click', function() {
    tipsModal.style.display = 'none';
  });

  // Click pe fereastra pentru a închide modalul
  window.addEventListener('click', function(event) {
    if (event.target === termsModal) {
      termsModal.style.display = 'none';
    } else if (event.target === tipsModal) {
      tipsModal.style.display = 'none';
    }
  });
});
