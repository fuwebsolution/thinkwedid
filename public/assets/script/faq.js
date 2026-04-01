document.addEventListener("DOMContentLoaded", () => {
    // FAQ Accordion Functionality
    const faqItems = document.querySelectorAll(".faq-item")
  
    faqItems.forEach((item) => {
      const question = item.querySelector(".faq-question")
  
      question.addEventListener("click", () => {
        // Toggle current item without checking if it's active first
        item.classList.toggle("active")
  
        // Calculate proper height for the answer to enable smooth animation
        const answer = item.querySelector(".faq-answer")
        const answerContent = answer.querySelector("div") || answer.firstElementChild
  
        if (item.classList.contains("active")) {
          // Set the max-height to the actual height of the content for smooth animation
          const height = answerContent ? answerContent.offsetHeight : answer.scrollHeight
          answer.style.maxHeight = height + "px"
          answer.style.paddingBottom = "1.5rem"
        } else {
          // Reset height when closing
          answer.style.maxHeight = "0"
          answer.style.paddingBottom = "0"
        }
      })
    })
  
    // Category Navigation
    const categoryLinks = document.querySelectorAll(".category-card")
  
    categoryLinks.forEach((link) => {
      link.addEventListener("click", function (e) {
        e.preventDefault()
  
        // Remove active class from all links
        categoryLinks.forEach((otherLink) => {
          otherLink.classList.remove("active")
        })
  
        // Add active class to clicked link
        this.classList.add("active")
  
        // Get the target section ID
        const targetId = this.getAttribute("href")
        const targetSection = document.querySelector(targetId)
  
        // Scroll to the target section
        if (targetSection) {
          window.scrollTo({
            top: targetSection.offsetTop - 100,
            behavior: "smooth",
          })
        }
      })
    })
  
    // Search Functionality
    const searchInput = document.getElementById("faqSearch")
    const clearSearchBtn = document.getElementById("clearSearch")
    const searchTags = document.querySelectorAll(".search-tag")
  
    if (searchInput) {
      searchInput.addEventListener("input", function () {
        const searchTerm = this.value.toLowerCase().trim()
  
        // Show/hide clear button
        if (searchTerm.length > 0) {
          clearSearchBtn.style.display = "block"
        } else {
          clearSearchBtn.style.display = "none"
        }
  
        // Search functionality
        if (searchTerm.length >= 2) {
          searchFAQs(searchTerm)
        } else {
          // Reset search
          resetSearch()
        }
      })
  
      // Clear search
      clearSearchBtn.addEventListener("click", () => {
        searchInput.value = ""
        clearSearchBtn.style.display = "none"
        resetSearch()
      })
  
      // Search tags
      searchTags.forEach((tag) => {
        tag.addEventListener("click", function () {
          const tagText = this.textContent.toLowerCase()
          searchInput.value = tagText
          clearSearchBtn.style.display = "block"
          searchFAQs(tagText)
        })
      })
    }
  
    function searchFAQs(searchTerm) {
      const faqItems = document.querySelectorAll(".faq-item")
      let matchFound = false
  
      faqItems.forEach((item) => {
        const question = item.querySelector(".faq-question h3").textContent.toLowerCase()
        const answer = item.querySelector(".faq-answer").textContent.toLowerCase()
  
        if (question.includes(searchTerm) || answer.includes(searchTerm)) {
          item.style.display = "block"
          item.classList.add("active")
  
          // Highlight matching text
          highlightText(item, searchTerm)
  
          matchFound = true
        } else {
          item.style.display = "none"
        }
      })
  
      // Show/hide sections based on whether they have visible items
      const faqSections = document.querySelectorAll(".faq-section")
      faqSections.forEach((section) => {
        const visibleItems = section.querySelectorAll('.faq-item[style="display: block;"]')
        if (visibleItems.length > 0) {
          section.style.display = "block"
        } else {
          section.style.display = "none"
        }
      })
  
      // Show message if no results found
      const noResultsMessage = document.getElementById("noResultsMessage")
      if (!matchFound) {
        if (!noResultsMessage) {
          const message = document.createElement("div")
          message.id = "noResultsMessage"
          message.className = "no-results"
          message.innerHTML = `
                      <p>No results found for "${searchTerm}"</p>
                      <p>Try a different search term or browse the categories</p>
                  `
          document.querySelector(".faq-content .container").appendChild(message)
        }
      } else if (noResultsMessage) {
        noResultsMessage.remove()
      }
    }
  
    function resetSearch() {
      // Show all FAQ items and sections
      const faqItems = document.querySelectorAll(".faq-item")
      const faqSections = document.querySelectorAll(".faq-section")
  
      faqItems.forEach((item) => {
        item.style.display = "block"
        item.classList.remove("active")
  
        // Remove highlights
        const question = item.querySelector(".faq-question h3")
        const answer = item.querySelector(".faq-answer")
  
        question.innerHTML = question.textContent
        answer.innerHTML = answer.innerHTML.replace(/<span class="highlight">([^<]+)<\/span>/g, "$1")
      })
  
      faqSections.forEach((section) => {
        section.style.display = "block"
      })
  
      // Remove no results message if it exists
      const noResultsMessage = document.getElementById("noResultsMessage")
      if (noResultsMessage) {
        noResultsMessage.remove()
      }
    }
  
    function highlightText(item, searchTerm) {
      const question = item.querySelector(".faq-question h3")
      const answer = item.querySelector(".faq-answer")
  
      // Create a regex that matches the search term (case insensitive)
      const regex = new RegExp(`(${searchTerm})`, "gi")
  
      // Highlight matches in question
      question.innerHTML = question.textContent.replace(regex, '<span class="highlight">$1</span>')
  
      // Highlight matches in answer paragraphs and list items
      const paragraphs = answer.querySelectorAll("p")
      const listItems = answer.querySelectorAll("li")
  
      paragraphs.forEach((p) => {
        p.innerHTML = p.innerHTML.replace(regex, '<span class="highlight">$1</span>')
      })
  
      listItems.forEach((li) => {
        li.innerHTML = li.innerHTML.replace(regex, '<span class="highlight">$1</span>')
      })
    }
  
    // Mobile menu toggle
    const hamburger = document.querySelector(".hamburger")
    const navLinks = document.querySelector(".nav-links")
  
    if (hamburger) {
      hamburger.addEventListener("click", function () {
        this.classList.toggle("active")
        navLinks.classList.toggle("active")
      })
    }
  
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
      anchor.addEventListener("click", function (e) {
        if (this.getAttribute("href") !== "#") {
          e.preventDefault()
  
          const targetId = this.getAttribute("href")
          const targetElement = document.querySelector(targetId)
  
          if (targetElement) {
            window.scrollTo({
              top: targetElement.offsetTop - 100,
              behavior: "smooth",
            })
  
            // Close mobile menu if open
            if (hamburger && hamburger.classList.contains("active")) {
              hamburger.classList.remove("active")
              navLinks.classList.remove("active")
            }
          }
        }
      })
    })
  })
  