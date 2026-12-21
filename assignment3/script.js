const facultyGrid = document.querySelector("#faculty-grid");
const searchInput = document.querySelector("#faculty-search");
const emptyState = document.querySelector("#empty-state");

const toSlug = (name) => name
  .toLowerCase()
  .trim()
  .replace(/[^a-z0-9]+/g, "-")
  .replace(/^-|-$/g, "");

const createFacultyCard = (faculty, index) => {
  const card = document.createElement("article");
  card.className = "faculty-card";
  card.style.setProperty("--card-delay", `${Math.min(index, 12) * 45}ms`);

  const image = document.createElement("img");
  image.className = "faculty-photo";
  image.src = faculty.photograph;
  image.alt = `Photograph of ${faculty.name}`;
  image.loading = "lazy";

  const content = document.createElement("div");
  content.className = "card-content";

  const designation = document.createElement("p");
  designation.className = "card-designation";
  designation.textContent = faculty.designation;

  const name = document.createElement("h3");
  name.textContent = faculty.name;

  const research = document.createElement("p");
  research.className = "card-research";
  research.textContent = faculty.researchAreas;

  const link = document.createElement("a");
  link.className = "primary-button card-button";
  link.href = `profile.html?faculty=${encodeURIComponent(toSlug(faculty.name))}`;
  link.target = "_blank";
  link.rel = "noopener";
  link.textContent = "View Profile";

  content.append(designation, name, research, link);
  card.append(image, content);
  return card;
};

const renderFaculty = (query = "") => {
  const normalizedQuery = query.trim().toLowerCase();
  const matches = window.facultyData.filter((faculty) => faculty.name.toLowerCase().includes(normalizedQuery));
  facultyGrid.replaceChildren(...matches.map(createFacultyCard));
  emptyState.hidden = matches.length !== 0;
};

searchInput.addEventListener("input", (event) => renderFaculty(event.target.value));
renderFaculty();
