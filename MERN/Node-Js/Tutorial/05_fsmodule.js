const fs = require('fs');


// Read File

// asynchronous processing
// fs.readFile('05_file.txt', 'utf8', (err, data) => {
//     console.log(err, data);
// });


// synchronous processing

const data = fs.readFileSync('05_file.txt');
// console.log(data);
// console.log(data.toString());  // to view data in string format


// Write file

// asynchronous processing
// fs.writeFile('05_file2.txt', 'This is a data', () => {
//     console.log("written to the file");
// });

// synchronous processing

const b = fs.writeFileSync('05_file2.txt', 'This is a data2');
console.log(b);

console.log("Finished reading file");
