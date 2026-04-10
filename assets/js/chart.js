
document.addEventListener("DOMContentLoaded",()=>{
const ctx=document.getElementById('chart');
if(ctx){
new Chart(ctx,{
type:'doughnut',
data:{labels:['Products','Orders','Users'],
datasets:[{data:[120,80,45]}]}
});
}
});
