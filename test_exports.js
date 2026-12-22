const fs = require('fs');
const content = fs.readFileSync('admin/index.php', 'utf8');

// Find return block of AdminApp
const retMatch = content.match(/return\s*\{([\s\S]*?)\}\s*;\s*\}\)\(\);/);
if (!retMatch) {
  console.error('Return block not found');
  process.exit(1);
}

const items = retMatch[1].split(',').map(s => s.trim()).filter(Boolean);
console.log('Total exported items:', items.length);

const functionCode = content.substring(content.indexOf('window.AdminApp = (function() {'), content.lastIndexOf('return {'));

items.forEach(item => {
  // check if item is defined as function or var or let or const in functionCode
  const regex = new RegExp(`(?:function\\s+${item}\\b|const\\s+${item}\\b|let\\s+${item}\\b|var\\s+${item}\\b)`);
  if (!regex.test(functionCode)) {
    console.error(`UNDEFINED EXPORT: ${item}`);
  } else {
    // console.log(`OK: ${item}`);
  }
});

