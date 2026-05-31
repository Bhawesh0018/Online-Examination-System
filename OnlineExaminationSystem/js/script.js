alert("Exam Started");
let timeLeft = 1800;
let timer = setInterval(function(){
let minutes = Math.floor(timeLeft/60);
let seconds = timeLeft%60;
document.getElementById("timer").innerHTML =
minutes + ":" + seconds;
timeLeft--;
if(timeLeft<=0){
clearInterval(timer);
alert("Time Over");
document.getElementById("examForm").submit();
}
},1000);
// Disable Right Click
document.addEventListener("contextmenu",
function(e){
e.preventDefault();
});
// Tab Switch Detection
let warning = 0;
document.addEventListener("visibilitychange",function(){
14
if(document.hidden){
warning++;
alert("Warning: Tab Switching Detected");
if(warning>=3){
alert("Exam Auto Submitted");
document.getElementById("examForm").submit();
}
}
})