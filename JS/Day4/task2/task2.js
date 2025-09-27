function processArray(arr, fun) {
  return fun(arr);
}

function square(arr) {
  let squaredArray = [];
  for (let i = 0; i < arr.length; i++) {
    squaredArray.push(arr[i] * arr[i]);
  }

  return squaredArray;
}

let arr = [1, 2, 3, 4, 5];
console.log(processArray(arr, square));
