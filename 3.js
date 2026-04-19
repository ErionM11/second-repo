const colors = ["red", "blue", "green", "purple", "orange"];

function randomColor() {
  const pick = colors[Math.floor(Math.random() * colors.length)];
  console.log("Your random color is:", pick);
}

randomColor();