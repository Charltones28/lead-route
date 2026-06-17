const path = require('path');

module.exports = {
  entry: './assets/src/js/admin.js',
  output: {
    filename: 'admin.min.js',
    path: path.resolve(__dirname, 'assets/dist/js'),
  },
};