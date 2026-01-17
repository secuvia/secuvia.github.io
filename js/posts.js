const POSTS = [
  {
    id:"reading-js-like-hacker",
    title:"Reading JavaScript Like a Security Researcher",
    excerpt:"How attackers analyze JavaScript to uncover hidden APIs and logic flaws.",
    category:"Research",
    date:"Jan 5, 2026",
    readTime:"8 min read",
    content:`
      <h2>Why Hackers Read JavaScript</h2>
      <p>JavaScript exposes hidden endpoints, roles, and feature flags.</p>

      <pre><code>fetch("/api/login",{method:"POST"})</code></pre>

      <h2>Key Takeaway</h2>
      <p>Client-side logic must never be trusted.</p>
    `
  },
  {
    id:"api-security-failures",
    title:"How APIs Fail in Production",
    excerpt:"Real API security issues discovered during enterprise audits.",
    category:"API",
    date:"Jan 12, 2026",
    readTime:"10 min read",
    content:`
      <h2>Broken Object Level Authorization</h2>
      <p>The #1 API vulnerability in production systems.</p>
    `
  },
  {
    id:"recon-workflow-2025",
    title:"My Complete Recon Workflow (2025)",
    excerpt:"A practical recon methodology used in real bug bounty hunting.",
    category:"Bug Bounty",
    date:"Nov 20, 2025",
    readTime:"12 min read",
    content:`
      <h2>Asset Discovery</h2>
      <p>Recon starts with asset mapping.</p>
    `
  }
];
