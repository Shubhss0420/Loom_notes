const quotes=[
 "You are doing great 💕",
 "Small steps matter 🌱",
 "Keep going ✨"
];

document.getElementById("quote").innerText =
quotes[Math.floor(Math.random()*quotes.length)];
