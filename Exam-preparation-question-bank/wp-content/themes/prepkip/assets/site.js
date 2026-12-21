(() => {
  const $ = (s, el = document) => el.querySelector(s);
  const $$ = (s, el = document) => [...el.querySelectorAll(s)];
  const menu = $("#menu"),
    nav = $("#nav"),
    exams = $("details", nav);
  menu.onclick = () =>
    menu.setAttribute("aria-expanded", nav.classList.toggle("open"));
  function close() {
    exams.open = false;
    nav.classList.remove("open");
    menu.setAttribute("aria-expanded", "false");
  }
  document.addEventListener("click", (e) => {
    if (!exams.contains(e.target)) exams.open = false;
    if (!e.target.closest(".top")) close();
  });
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") close();
  });

  pk.user = Number(pk.user);
  let state = pk.progress;
  if (!pk.user) {
    try {
      state = JSON.parse(localStorage.getItem(pk.key)) || state;
    } catch {}
  }
  async function record(course, kind, data = {}) {
    const key = data.uid ? course + "-" + data.uid : course;
    let result = {};
    if (pk.user || kind === "answers") {
      const response = await fetch(pk.ajax, {
        method: "POST",
        body: new URLSearchParams({
          action: "pk_record",
          _ajax_nonce: pk.nonce,
          kind,
          course,
          ...data,
        }),
      });
      const json = await response.json();
      if (!json.success) throw Error("Unable to save. Reload and try again.");
      result = json.data;
    }
    state[kind] = {
      ...state[kind],
      [key]:
        kind === "saved"
          ? !!data.save
          : kind === "lessons" || data.answer === result.correct,
    };
    if (!pk.user) {
      try {
        localStorage.setItem(pk.key, JSON.stringify(state));
      } catch {}
    }
    return result;
  }
  const complete = $("#complete");
  if (complete) {
    const id = complete.dataset.course;
    function done() {
      complete.textContent = "Lesson completed ✓";
      complete.disabled = true;
    }
    if (state.lessons[id]) done();
    complete.onclick = async () => {
      complete.disabled = true;
      try {
        await record(id, "lessons");
        done();
      } catch {
        complete.textContent = "Retry completion";
        complete.disabled = false;
      }
    };
  }
  const quiz = $(".quiz");
  if (quiz) {
    const items = JSON.parse(quiz.dataset.items),
      id = quiz.dataset.id;
    const get = (s) => $(s, quiz);
    const title = get("h2"),
      choices = get(".choices"),
      submit = get(".submit"),
      skip = get(".skipq"),
      feedback = get(".feedback"),
      save = get(".save");
    const order = items.map(
      (_, i) => (i + Number(quiz.dataset.start)) % items.length,
    );
    let step, question, choice, checked, score, pending;
    function bookmark() {
      const saved = !!state.saved[id + "-" + question.uid];
      save.setAttribute("aria-pressed", saved);
      save.title = saved ? "Remove bookmark" : "Save question";
      save.setAttribute("aria-label", save.title);
    }
    save.onclick = async () => {
      save.disabled = true;
      try {
        await record(id, "saved", {
          uid: question.uid,
          save: Number(save.getAttribute("aria-pressed") !== "true"),
        });
        bookmark();
      } catch {
        feedback.textContent = "Could not save. Reload and try again.";
      }
      save.disabled = false;
    };
    function render(focus = true) {
      checked = false;
      choice = null;
      feedback.textContent = "";
      feedback.className = "feedback";
      choices.replaceChildren();
      question = items[order[step]];
      get(".track i").style.width =
        (100 * Math.min(step + 1, items.length)) / items.length + "%";
      if (!question) {
        get(".count").textContent = "Set complete";
        title.textContent = "You scored " + score + " out of " + items.length;
        save.hidden = skip.hidden = true;
        feedback.textContent = matchesPerfect()
          ? "Perfect score! Try another set."
          : "Try again to improve your score.";
        submit.textContent = "Try again";
        const link = document.createElement("a");
        link.href = pk.base;
        link.className = "link";
        link.textContent = "See my progress →";
        get(".qfoot").append(link);
      } else {
        get(".qfoot a")?.remove();
        save.hidden = skip.hidden = false;
        bookmark();
        get(".count").textContent =
          "Question " + (step + 1) + " of " + items.length;
        title.textContent = question.q;
        submit.textContent = "Check answer";
        question.answers.forEach((text, i) => {
          const button = document.createElement("button"),
            letter = document.createElement("b");
          letter.textContent = "ABCD"[i];
          button.append(letter, document.createTextNode(text));
          button.setAttribute("aria-pressed", "false");
          button.onclick = () => {
            if (checked || pending) return;
            choice = i;
            feedback.textContent = "";
            $$(".choices button", quiz).forEach((b) =>
              b.setAttribute("aria-pressed", b === button),
            );
          };
          choices.append(button);
        });
      }
      if (focus) title.focus({ preventScroll: true });
    }
    function matchesPerfect() {
      return score === items.length;
    }
    function restart(focus) {
      step = score = 0;
      render(focus);
    }
    function next() {
      step++;
      render();
    }
    skip.onclick = () => {
      if (!checked && !pending) next();
    };
    submit.onclick = async () => {
      if (!question) return restart(true);
      if (checked) return next();
      if (choice === null) {
        feedback.textContent = "Select an answer first.";
        return;
      }
      pending = submit.disabled = skip.disabled = true;
      submit.textContent = "Checking…";
      feedback.textContent = "";
      try {
        const { correct, why } = await record(id, "answers", {
          uid: question.uid,
          answer: choice,
        });
        checked = true;
        const right = choice === correct;
        if (right) score++;
        [...choices.children].forEach((b, i) => {
          b.disabled = true;
          if (i === correct) b.classList.add("correct");
          else if (i === choice) b.classList.add("wrong");
        });
        feedback.classList.add(right ? "good" : "retry");
        feedback.textContent =
          (right ? "Correct! " : "Answer " + "ABCD"[correct] + ". ") + why;
        skip.hidden = true;
        submit.textContent =
          step === items.length - 1 ? "See results" : "Next question →";
      } catch {
        submit.textContent = "Check answer";
        feedback.textContent = "Could not check. Reload and try again.";
      } finally {
        pending = submit.disabled = skip.disabled = false;
      }
    };
    restart(false);
  }
  const cards = $$(".course");
  if ($("#search")) {
    const filter = () => {
      const text = $("#search").value.trim().toLowerCase(),
        exam = $("#exam").value,
        access = $("#access").value;
      cards.forEach(
        (c) =>
          (c.hidden =
            (exam && c.dataset.exam !== exam) ||
            !c.textContent.toLowerCase().includes(text) ||
            !$("small", c).textContent.includes(access)),
      );
      $("#nothing").hidden = cards.some((c) => !c.hidden);
    };
    $$(".filters input,.filters select").forEach((el) =>
      el.addEventListener("input", filter),
    );
    filter();
  }
  if ($("#metric0")) {
    let count = 0,
      right = 0,
      lessons = 0;
    cards.forEach((c) => {
      const keys = JSON.parse(c.dataset.keys),
        answered = keys.filter((k) => Object.hasOwn(state.answers, k));
      count += answered.length;
      right += answered.filter((k) => state.answers[k]).length;
      const done = !!state.lessons[c.dataset.id];
      if (done) lessons++;
      $("p", c).textContent =
        answered.length +
        "/" +
        keys.length +
        " answered · " +
        (done ? "Lesson complete" : "Lesson open");
      const track = document.createElement("div");
      track.className = "track";
      track.append(document.createElement("i"));
      track.firstChild.style.width =
        (100 * (answered.length + Number(done))) / (keys.length + 1) + "%";
      c.insertBefore(track, $(".cardfoot", c));
    });
    $("#metric0").textContent = count;
    $("#metric1").textContent =
      (count ? Math.round((100 * right) / count) : 0) + "%";
    $("#metric2").textContent = lessons + "/" + cards.length;
    $$(".saved").forEach((el) => (el.hidden = !state.saved[el.dataset.key]));
    $("#empty").hidden = !!$(".saved:not([hidden])");
  }
})();
