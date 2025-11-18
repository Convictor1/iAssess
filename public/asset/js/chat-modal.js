// Chat Modal/Sidebar JavaScript functionality
(() => {
  // Close sidebar functionality
  document.addEventListener('DOMContentLoaded', () => {
    const closeBtn = document.getElementById('closeChatSidebarBtn');
    const sidebar = document.getElementById('chatSidebarDropdown');
    
    if (closeBtn && sidebar) {
      closeBtn.addEventListener('click', () => {
        sidebar.classList.remove('show');
      });
    }
    
    // Close on escape key
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && sidebar?.classList.contains('show')) {
        sidebar.classList.remove('show');
      }
    });
    
    // Close when clicking outside
    document.addEventListener('click', (e) => {
      if (sidebar?.classList.contains('show') && 
          !sidebar.contains(e.target) && 
          !e.target.closest('.messages-btn')) {
        sidebar.classList.remove('show');
      }
    });
  });
})();

