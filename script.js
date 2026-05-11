document.addEventListener('DOMContentLoaded', function () {
  const textInput = document.getElementById('inputKomentar');
  const charCounter = document.getElementById('charCounter');

  if (textInput && charCounter) {
    const maxLength = textInput.getAttribute('maxlength');
    textInput.addEventListener('input', function () {
      const currentLength = textInput.value.length;
      charCounter.textContent = currentLength + ' / ' + maxLength;
      if (currentLength >= maxLength) {
        charCounter.style.color = 'red';
      } else {
        charCounter.style.color = '#666';
      }
    });
  }
});
