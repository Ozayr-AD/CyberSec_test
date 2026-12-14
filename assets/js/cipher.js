// Cipher mini app (pages/cipher.php). Only A–Z and a–z change; every other character is kept.
(() => {
  const form = document.querySelector('[data-cipher]');
  if (!form) return;

  const shiftLetter = (letter, by) => {
    const base = letter <= 'Z' ? 65 : 97;
    return String.fromCharCode(((letter.charCodeAt(0) - base + by) % 26 + 26) % 26 + base);
  };
  const ciphers = {
    caesar: (text, sign, shift) => text.replace(/[A-Za-z]/g, (letter) => shiftLetter(letter, sign * shift)),
    vigenere: (text, sign, shifts) => {
      let position = 0;
      return text.replace(/[A-Za-z]/g, (letter) => shiftLetter(letter, sign * shifts[position++ % shifts.length]));
    },
    atbash: (text) => text.replace(/[A-Za-z]/g, (letter) => shiftLetter(letter, 25 - 2 * (letter.toUpperCase().charCodeAt(0) - 65))),
  };

  const output = form.querySelector('#cipher-output');
  const update = () => {
    const { cipher, direction, shift, keyword, text } = form.elements;
    const name = cipher.value;
    form.querySelectorAll('[data-key-for]').forEach((field) => { field.hidden = field.dataset.keyFor !== name; });
    form.querySelector('[data-direction]').disabled = name === 'atbash'; // Atbash undoes itself
    const shifts = [...keyword.value.toUpperCase().replace(/[^A-Z]/g, '')].map((letter) => letter.charCodeAt(0) - 65);
    const missingKey = name === 'vigenere' && shifts.length === 0;
    output.placeholder = missingKey ? form.dataset.emptyKey : '';
    output.value = missingKey ? '' : ciphers[name](text.value, Number(direction.value), name === 'caesar' ? Number(shift.value) || 0 : shifts);
  };

  form.addEventListener('input', update);
  form.addEventListener('submit', (event) => event.preventDefault());
  form.hidden = false;
  update();
})();
