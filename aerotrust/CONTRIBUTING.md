# Contributing to AeroTrust

Thank you for your interest in contributing to AeroTrust! This document provides guidelines for contributing to the project.

## Getting Started

1. Fork the repository
2. Clone your fork: `git clone https://github.com/yourusername/aerotrust.git`
3. Create a branch: `git checkout -b feature/your-feature-name`
4. Make your changes
5. Test your changes
6. Commit: `git commit -m "Add your feature"`
7. Push: `git push origin feature/your-feature-name`
8. Create a Pull Request

## Development Setup

See [SETUP_GUIDE.md](SETUP_GUIDE.md) for detailed setup instructions.

## Code Style

### Python (Backend)
- Follow PEP 8 style guide
- Use type hints
- Write docstrings for functions
- Keep functions small and focused
- Use meaningful variable names

Example:
```python
def calculate_payout(fault_type: str) -> int:
    """Calculate payout amount based on fault type.
    
    Args:
        fault_type: Type of fault detected
        
    Returns:
        Payout amount in rupees
    """
    payout_map = {
        "Crew Late": 10000,
        "Fuel Delay": 7500,
        "Gate Block": 5500
    }
    return payout_map.get(fault_type, 0)
```

### JavaScript/React (Frontend)
- Use functional components with hooks
- Follow Airbnb React style guide
- Use meaningful component names
- Keep components small and reusable
- Use PropTypes or TypeScript

Example:
```jsx
const ClaimCard = ({ claim, onAuthorize }) => {
  return (
    <div className="claim-card">
      <h3>{claim.claim_id}</h3>
      <button onClick={() => onAuthorize(claim.claim_id)}>
        Authorize
      </button>
    </div>
  )
}
```

## Commit Messages

Use clear, descriptive commit messages:

- `feat: Add new feature`
- `fix: Fix bug in oracle engine`
- `docs: Update API documentation`
- `style: Format code`
- `refactor: Refactor payment service`
- `test: Add tests for claim generation`
- `chore: Update dependencies`

## Testing

### Backend Tests
```bash
cd backend
pytest
```

### Frontend Tests
```bash
cd frontend
npm test
```

## Pull Request Process

1. Update documentation if needed
2. Add tests for new features
3. Ensure all tests pass
4. Update CHANGELOG.md
5. Request review from maintainers

## Areas for Contribution

### High Priority
- [ ] Real YOLO model integration
- [ ] Real Whisper model integration
- [ ] Unit tests for all services
- [ ] Integration tests
- [ ] Performance optimization

### Medium Priority
- [ ] Mobile app (React Native)
- [ ] Real-time WebSocket updates
- [ ] Email notifications
- [ ] SMS notifications
- [ ] Multi-language support

### Low Priority
- [ ] Dark mode
- [ ] Accessibility improvements
- [ ] Analytics dashboard
- [ ] Export reports
- [ ] Advanced filtering

## Bug Reports

When reporting bugs, include:
- Description of the bug
- Steps to reproduce
- Expected behavior
- Actual behavior
- Screenshots (if applicable)
- Environment (OS, browser, versions)

## Feature Requests

When requesting features, include:
- Description of the feature
- Use case / problem it solves
- Proposed solution
- Alternative solutions considered

## Code Review

All submissions require review. We use GitHub pull requests for this purpose.

## Community

- Be respectful and inclusive
- Help others learn
- Give constructive feedback
- Follow the code of conduct

## License

By contributing, you agree that your contributions will be licensed under the MIT License.

## Questions?

Feel free to open an issue or contact the maintainers.

---

Thank you for contributing to AeroTrust! 🚀
