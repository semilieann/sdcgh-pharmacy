# Fix Docker Installation Error on Debian

The `containerd.io` package conflicts with `containerd` and `runc`. Here's the fix:

## Option 1: Clean Install (Recommended)

```bash
# Remove conflicting packages
sudo apt remove -y containerd runc

# Now install Docker properly
sudo apt update
sudo apt install -y apt-transport-https ca-certificates curl gnupg lsb-release git

# Add Docker GPG key
curl -fsSL https://download.docker.com/linux/debian/gpg | sudo gpg --dearmor -o /usr/share/keyrings/docker-archive-keyring.gpg

# Add Docker repository
echo "deb [arch=amd64 signed-by=/usr/share/keyrings/docker-archive-keyring.gpg] https://download.docker.com/linux/debian $(lsb_release -cs) stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null

# Install Docker from official repository
sudo apt update

sudo apt install -y docker-ce docker-ce-cli docker-compose-plugin

# Install standalone Docker Compose
sudo curl -L "https://github.com/docker/compose/releases/latest/download/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose
sudo chmod +x /usr/local/bin/docker-compose

# Verify
docker --version
docker-compose --version
```

## Option 2: Keep Existing containerd

If you need to keep `containerd` and `runc` for other reasons:

```bash
# Install Docker without containerd
sudo apt install -y docker-ce docker-ce-cli

# Install Docker Compose
sudo curl -L "https://github.com/docker/compose/releases/latest/download/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose
sudo chmod +x /usr/local/bin/docker-compose

# Verify
docker --version
docker-compose --version
```

## Start Docker Service

```bash
# Start Docker daemon
sudo systemctl start docker

# Enable on boot
sudo systemctl enable docker

# Add user to docker group (avoid using sudo)
sudo usermod -aG docker $USER

# Apply group changes
newgrp docker

# Verify Docker is working
docker ps
```

## If Still Getting Errors

```bash
# Try the legacy approach
sudo apt install -y docker-compose  # Standalone package instead of plugin

# Or use pip
sudo apt install -y python3-pip
sudo pip3 install docker-compose

# Check version
docker-compose --version
```

## Verify Installation

```bash
# All commands should work without errors:
docker --version
docker-compose --version
docker ps
docker images
```

If all 4 commands work, Docker is properly installed! 🎉

---

## Once Docker is Working

Continue with these commands:

```bash
# Create directories
sudo mkdir -p /opt/docker/{sdcgh-pharmacy/{docker-compose/nginx,docker-compose/php},n8n/ssl}
sudo chown $USER:$USER /opt/docker

# Verify
ls -la /opt/docker
```

Then follow [QUICK_START.md](QUICK_START.md) from step 3 onwards.
