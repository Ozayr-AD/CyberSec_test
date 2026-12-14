// Security Gauntlet (pages/security-gauntlet.php): check each round once and keep the score.
(() => {
  const game = document.querySelector('[data-gauntlet]');
  if (!game) return;

  const rounds = [...game.querySelectorAll('[data-round]')];
  const scoreLine = game.querySelector('[data-score]');
  const result = game.querySelector('[data-result]');
  let score = 0;
  let answered = 0;
  const fill = (template) => template.replace('{score}', score).replace('{total}', rounds.length);

  rounds.forEach((round) => {
    const button = round.querySelector('[data-check]');
    button.addEventListener('click', () => {
      const chosen = round.querySelector('input:checked');
      if (!chosen) {
        round.querySelector('input').focus();
        return;
      }
      const isCorrect = chosen.hasAttribute('data-correct');
      round.querySelectorAll('input').forEach((input) => { input.disabled = true; });
      round.querySelector('input[data-correct]').closest('label').classList.add('is-correct');
      if (!isCorrect) chosen.closest('label').classList.add('is-wrong');
      if (isCorrect) score += 1;
      answered += 1;

      const feedback = round.querySelector('[data-feedback]');
      feedback.querySelector('[data-verdict]').textContent = isCorrect ? game.dataset.correct : game.dataset.wrong;
      feedback.hidden = false;
      button.hidden = true;
      feedback.focus(); // the button is gone, so move focus to the explanation
      scoreLine.textContent = fill(scoreLine.dataset.template);
      if (answered === rounds.length) result.textContent = fill(result.dataset.template);
    });
  });

  scoreLine.textContent = fill(scoreLine.dataset.template);
  game.hidden = false;
})();
