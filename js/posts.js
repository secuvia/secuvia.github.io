<script>
const POSTS = [
  {
    id: "reading-js-like-hacker",
    title: "Reading JavaScript Like a Security Researcher",
    excerpt: "How attackers analyze JavaScript to uncover hidden APIs and logic flaws.",
    category: "Research",
    date: "2026-01-05",
    readTime: "8 min read",
    content: `
      <h2>Why JavaScript Matters</h2>
      <p>Client-side JavaScript often exposes hidden business logic...</p>

      <h3>What to Look For</h3>
      <ul>
        <li>Hidden endpoints</li>
        <li>Feature flags</li>
        <li>Authorization logic</li>
      </ul>

      <pre><code class="language-js">
fetch("/api/internal/users")
  .then(res => res.json())
  .then(console.log)
      </code></pre>
    `
  },

  {
    id: "recon-workflow-2025",
    title: "My Complete Recon Workflow (2025 Edition)",
    excerpt: "A practical recon methodology used in real bug bounty engagements.",
    category: "Bug Bounty",
    date: "2025-11-20",
    readTime: "12 min read",
    content: `
      <h2>Recon Is Everything</h2>
      <p>Recon is where most bugs are found...</p>
    `
  },

  {
    id: "api-security-failures",
    title: "How APIs Fail in Production",
    excerpt: "Common API security failures found during enterprise audits.",
    category: "API",
    date: "2026-01-12",
    readTime: "9 min read",
    content: `
      <h2>Broken Access Control</h2>
      <p>APIs frequently trust user input too much...</p>
    `
  }
];
</script>
