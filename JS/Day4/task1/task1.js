function applyOperation(n1, n2, oper) {
  return oper(n1, n2);
}

function add(n1, n2) {
  return n1 + n2;
}
function multiply(n1, n2) {
  return n1 * n2;
}

console.log(applyOperation(5, 3, add));
console.log(applyOperation(5, 3, multiply));
console.log(applyOperation(10, 2, (a, b) => a - b));
console.log(applyOperation(10, 2, (a, b) => a / b));
