import { Navbar, NavbarBrand, Nav, NavItem, NavLink } from "reactstrap";

export default function TopNavbar() {
  return (
    <Navbar color="dark" dark expand="md" className="px-4 shadow">
      <NavbarBrand href="/">Sweetella Admin</NavbarBrand>
      <Nav className="ms-auto" navbar>
        <NavItem>
          <NavLink href="#profile">Profile</NavLink>
        </NavItem>
        <NavItem>
          <NavLink href="#logout">Logout</NavLink>
        </NavItem>
      </Nav>
    </Navbar>
  );
}
