(function () {
  const form = document.querySelector("#survey-form");
  if (!form) return;

  const submitButton = document.querySelector("#submit");
  const submitButtonText = submitButton?.querySelector(".btn-text");
  const formStatus = document.querySelector("#form-status");
  const comments = document.querySelector("#comments");
  const commentsCounter = document.querySelector("#comments-counter");

  const fields = {
    name: {
      input: document.querySelector("#name"),
      error: document.querySelector("#name-error"),
      validate: (value) => {
        const trimmed = value.trim();
        if (!trimmed) return "Please enter your full name.";
        if (trimmed.length < 2) return "Name must be at least 2 characters.";
        if (trimmed.length > 100) return "Name must not exceed 100 characters.";
        return "";
      },
    },
    email: {
      input: document.querySelector("#email"),
      error: document.querySelector("#email-error"),
      validate: (value) => {
        const trimmed = value.trim();
        if (!trimmed) return "Please enter your email address.";
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(trimmed))
          return "Please enter a valid email address.";
        return "";
      },
    },
    experience: {
      input: document.querySelector("#experience"),
      error: document.querySelector("#experience-error"),
      validate: (value) => {
        const trimmed = value.trim();
        if (!trimmed) return "Please enter your years of experience.";
        const number = Number(trimmed);
        if (!Number.isInteger(number))
          return "Experience must be a whole number.";
        if (number < 0 || number > 20)
          return "Experience must be between 0 and 20.";
        return "";
      },
    },
    level: {
      input: document.querySelector("#level"),
      error: document.querySelector("#level-error"),
      validate: (value) => {
        if (!value) return "Please select your current level.";
        return "";
      },
    },
    comments: {
      input: document.querySelector("#comments"),
      error: document.querySelector("#comments-error"),
      validate: (value) => {
        if (value.trim().length > 2000)
          return "Comments must not exceed 2000 characters.";
        return "";
      },
    },
  };

  const goalInputs = document.querySelectorAll(
    'input[name="learning_goal_id"]',
  );
  const technologiesInputs = document.querySelectorAll(
    'input[name="technologies[]"]',
  );
  const goalError = document.querySelector("#goal-error");
  const technologiesError = document.querySelector("#technologies-error");
  const goalFieldset = goalInputs[0]?.closest("fieldset");
  const technologiesFieldset = technologiesInputs[0]?.closest("fieldset");

  const setFieldState = (fieldName) => {
    const field = fields[fieldName];
    if (!field?.input || !field?.error) return true;

    const value = field.input.value;
    const errorMessage = field.validate(value);

    field.error.textContent = errorMessage;
    field.input.classList.remove("input-error");
    field.input.removeAttribute("aria-invalid");

    if (errorMessage) {
      field.input.classList.add("input-error");
      field.input.setAttribute("aria-invalid", "true");
      return false;
    }

    return true;
  };

  const validateGoal = () => {
    const hasSelection = Array.from(goalInputs).some((input) => input.checked);

    if (goalError) {
      goalError.textContent = hasSelection
        ? ""
        : "Please select your primary learning goal.";
    }

    if (goalFieldset) {
      if (hasSelection) {
        goalFieldset.removeAttribute("aria-invalid");
      } else {
        goalFieldset.setAttribute("aria-invalid", "true");
      }
    }

    return hasSelection;
  };

  const validateTechnologies = () => {
    const hasSelection = Array.from(technologiesInputs).some(
      (input) => input.checked,
    );

    if (technologiesError) {
      technologiesError.textContent = hasSelection
        ? ""
        : "Please select at least one technology.";
    }

    if (technologiesFieldset) {
      if (hasSelection) {
        technologiesFieldset.removeAttribute("aria-invalid");
      } else {
        technologiesFieldset.setAttribute("aria-invalid", "true");
      }
    }

    return hasSelection;
  };

  Object.keys(fields).forEach((fieldName) => {
    const field = fields[fieldName];
    if (!field.input) return;

    field.input.addEventListener("input", () => setFieldState(fieldName));
    field.input.addEventListener("blur", () => setFieldState(fieldName));
  });

  goalInputs.forEach((input) => {
    input.addEventListener("change", validateGoal);
  });

  technologiesInputs.forEach((input) => {
    input.addEventListener("change", validateTechnologies);
  });

  if (comments && commentsCounter) {
    const updateCounter = () => {
      commentsCounter.textContent = `${comments.value.length} / 2000 characters`;
    };

    updateCounter();
    comments.addEventListener("input", updateCounter);
  }

  form.addEventListener("submit", (event) => {
    let isValid = true;
    let firstInvalidField = null;

    Object.keys(fields).forEach((fieldName) => {
      const validField = setFieldState(fieldName);

      if (!validField && !firstInvalidField) {
        firstInvalidField = fields[fieldName].input;
      }

      if (!validField) {
        isValid = false;
      }
    });

    const validGoal = validateGoal();
    const validTechnologies = validateTechnologies();

    if (!validGoal && !firstInvalidField) {
      firstInvalidField = goalInputs[0];
    }

    if (!validTechnologies && !firstInvalidField) {
      firstInvalidField = technologiesInputs[0];
    }

    if (!validGoal || !validTechnologies) {
      isValid = false;
    }

    if (!isValid) {
      event.preventDefault();

      if (formStatus) {
        formStatus.textContent =
          "Please fix the highlighted fields before submitting.";
        formStatus.classList.remove("success");
        formStatus.classList.add("error");
      }

      firstInvalidField?.focus();
      return;
    }

    if (submitButton && submitButtonText) {
      submitButton.disabled = true;
      submitButtonText.textContent = "Submitting...";
    }

    if (formStatus) {
      formStatus.textContent = "Submitting your survey...";
      formStatus.classList.remove("error", "success");
    }
  });
})();
